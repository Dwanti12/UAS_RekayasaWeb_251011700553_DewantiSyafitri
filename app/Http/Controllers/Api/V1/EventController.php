<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\EventResource;
use App\Models\Event;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class EventController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $perPage = min(max((int) $request->query('per_page', 10), 1), 50);
        $kata = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');

        $events = $this->query()
            ->when($kata !== '', fn ($q) => $q->where(function ($w) use ($kata) {
                $w->where('nama_event', 'like', "%{$kata}%")
                  ->orWhere('lokasi', 'like', "%{$kata}%");
            }))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->paginate($perPage);

        return $this->ok(
            'Daftar event berhasil diambil.',
            EventResource::collection($events->getCollection())->resolve(),
            200,
            ['meta' => [
                'current_page' => $events->currentPage(),
                'per_page'     => $events->perPage(),
                'total'        => $events->total(),
                'last_page'    => $events->lastPage(),
            ]]
        );
    }

    public function show(int $id): JsonResponse
    {
        $event = $this->query()->find($id);
        if (! $event) {
            return $this->fail('Event tidak ditemukan.', null, 404);
        }
        return $this->ok('Detail event berhasil diambil.', new EventResource($event));
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), $this->rules(), $this->messages());
        if ($validator->fails()) {
            return $this->fail('Validasi gagal.', $validator->errors()->toArray(), 422);
        }
        $data = $validator->validated();
        $data['slug'] = $this->buatSlug($data['nama_event']);
        $event = Event::create($data);
        return $this->ok('Event berhasil ditambahkan.', new EventResource($this->query()->find($event->id)), 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $event = Event::find($id);
        if (! $event) {
            return $this->fail('Event tidak ditemukan.', null, 404);
        }
        $validator = Validator::make($request->all(), $this->rules(), $this->messages());
        if ($validator->fails()) {
            return $this->fail('Validasi gagal.', $validator->errors()->toArray(), 422);
        }
        $data = $validator->validated();

        // Kuota baru tidak boleh lebih kecil dari tiket yang sudah terjual
        $terpakai = (int) $event->pendaftarans()
            ->where('status', '!=', 'batal')
            ->sum('jumlah_tiket');  

        if ($data['kuota'] < $terpakai) {
            return $this->fail('Validasi gagal.', [
                'kuota' => ["Kuota tidak boleh kurang dari tiket yang sudah terjual ({$terpakai})."],
            ], 422);
        }

        if ($data['nama_event'] !== $event->nama_event) {
            $data['slug'] = $this->buatSlug($data['nama_event'], $event->id);
        }
        $event->update($data);
        return $this->ok('Event berhasil diperbarui.', new EventResource($this->query()->find($event->id)));
    }

    public function destroy(int $id): JsonResponse
    {
        $event = Event::find($id);
        if (! $event) {
            return $this->fail('Event tidak ditemukan.', null, 404);
        }
        if ($event->pendaftarans()->exists()) {
            return $this->fail('Event tidak bisa dihapus karena sudah ada peserta yang mendaftar.', null, 409);
        }
        $event->delete();
        return $this->ok('Event berhasil dihapus.', null);
    }

    public function check(int $id): JsonResponse
    {
        $event = $this->query()->find($id);
        if (! $event) {
            return $this->fail('Event tidak ditemukan.', null, 404);
        }
        $terpakai = (int) $event->terpakai;
        $sisaKuota = max(0, (int) $event->kuota - $terpakai);
        $alasan = [];
        if ($event->status !== 'open') $alasan[] = 'Status event bukan open.';
        if (Carbon::parse($event->tanggal_mulai)->lt(now()->startOfDay())) $alasan[] = 'Tanggal mulai sudah lewat.';
        if ($sisaKuota <= 0) $alasan[] = 'Kuota sudah penuh.';
        $bisaDaftar = count($alasan) === 0;
        return $this->ok(
            $bisaDaftar ? 'Event bisa didaftar.' : 'Event tidak bisa didaftar.',
            [
                'event_id' => $event->id,
                'nama_event' => $event->nama_event,
                'status' => $event->status,
                'tanggal_mulai' => Carbon::parse($event->tanggal_mulai)->format('Y-m-d H:i:s'),
                'kuota' => (int) $event->kuota,
                'terpakai' => $terpakai,
                'sisa_kuota' => $sisaKuota,
                'bisa_daftar' => $bisaDaftar,
                'alasan' => $alasan,
            ]
        );
    }

    private function query()
    {
        return Event::with('kategoriEvent')->withSum(
            ['pendaftarans as terpakai' => fn ($q) => $q->where('status', '!=', 'batal')],
            'jumlah_tiket'
        );
    }

    private function rules(): array
    {
        return [
            'kategori_event_id' => ['required', 'exists:kategori_events,id'],
            'nama_event' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'lokasi' => ['required', 'string', 'max:150'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after:tanggal_mulai'],
            'kuota' => ['required', 'integer', 'min:1'],
            'harga_tiket' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'status' => ['required', 'in:open,draft,closed'],
        ];
    }

    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'nama_event.required' => 'Nama event wajib diisi.',
            'kategori_event_id.required' => 'Kategori wajib dipilih.',
            'kategori_event_id.exists' => 'Kategori tidak ditemukan.',
            'tanggal_selesai.after' => 'Tanggal selesai harus setelah tanggal mulai.',
            'kuota.min' => 'Kuota minimal 1.',
            'harga_tiket.min' => 'Harga tiket tidak boleh negatif.',
            'status.in' => 'Status harus salah satu dari: open, draft, closed.',
        ];
    }

    private function buatSlug(string $nama, ?int $ignoreId = null): string
    {
        $dasar = Str::slug($nama);
        $slug = $dasar;
        $i = 2;
        while (
            Event::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $dasar.'-'.$i++;
        }
        return $slug;
    }
}