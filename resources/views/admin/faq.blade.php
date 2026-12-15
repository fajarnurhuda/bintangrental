@extends('layouts.admin')

@section('title', 'Master FAQ & Syarat Ketentuan — Admin Bintang Rental')
@section('page_title', 'Master FAQ & Syarat Ketentuan')
@section('page_subtitle', 'Kelola tabel faqs dan terms pada database MySQL')

@section('content')
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
    <!-- FAQ -->
    <div class="flex flex-col gap-5">
      <form action="{{ route('admin.faq.store') }}" method="POST" class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-5 flex flex-col gap-3">
        @csrf
        <h2 class="font-headline font-bold text-base">Tambah Pertanyaan Umum (FAQ)</h2>
        <input type="text" name="question" required placeholder="Pertanyaan..." class="rounded border border-light-outline-variant text-sm px-3 py-2">
        <textarea name="answer" rows="3" required placeholder="Jawaban..." class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
        <button type="submit" class="py-2 rounded bg-light-primary text-light-on-primary text-xs font-semibold cursor-pointer">+ Simpan FAQ</button>
      </form>

      <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant overflow-hidden">
        <div class="p-4 border-b border-light-outline-variant">
          <h3 class="font-headline font-bold text-sm">Daftar FAQ ({{ $faqs->count() }}) — <code class="font-mono text-xs">faqs</code></h3>
        </div>
        <div class="divide-y divide-light-outline-variant">
          @foreach($faqs as $faq)
            <div class="p-4 flex items-start justify-between gap-3">
              <div>
                <p class="font-semibold text-sm">{{ $faq->question }}</p>
                <p class="text-xs text-light-on-surface-variant mt-1">{{ $faq->answer }}</p>
              </div>
              <div class="flex items-center gap-1 shrink-0">
                <button
                  type="button"
                  onclick="openEditFaqModal(this)"
                  data-action="{{ route('admin.faq.update', $faq->id) }}"
                  data-question="{{ $faq->question }}"
                  data-answer="{{ $faq->answer }}"
                  data-category="{{ $faq->category }}"
                  data-active="{{ $faq->is_active ? '1' : '0' }}"
                  class="p-1.5 text-light-tertiary hover:bg-light-surface-container-low rounded cursor-pointer"
                  title="Edit FAQ"
                >
                  <span class="material-symbols-outlined text-base">edit</span>
                </button>
                <form action="{{ route('admin.faq.delete', $faq->id) }}" method="POST" data-confirm="Hapus FAQ ini?">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="p-1.5 text-light-error hover:bg-light-error-container/50 rounded cursor-pointer" title="Hapus FAQ">
                    <span class="material-symbols-outlined text-base">delete</span>
                  </button>
                </form>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <!-- Syarat & Ketentuan -->
    <div class="flex flex-col gap-5">
      <form action="{{ route('admin.term.store') }}" method="POST" class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-5 flex flex-col gap-3">
        @csrf
        <h2 class="font-headline font-bold text-base">Tambah Bagian Syarat &amp; Ketentuan</h2>
        <input type="text" name="title" required placeholder="Judul bagian (mis: 5. Kebijakan Asuransi)" class="rounded border border-light-outline-variant text-sm px-3 py-2">
        <textarea name="items_text" rows="3" required placeholder="Tulis poin S&K (pisahkan dengan baris baru)..." class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
        <button type="submit" class="py-2 rounded bg-light-primary text-light-on-primary text-xs font-semibold cursor-pointer">+ Simpan Syarat</button>
      </form>

      <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant overflow-hidden">
        <div class="p-4 border-b border-light-outline-variant">
          <h3 class="font-headline font-bold text-sm">Daftar Syarat &amp; Ketentuan ({{ $terms->count() }}) — <code class="font-mono text-xs">terms</code></h3>
        </div>
        <div class="divide-y divide-light-outline-variant">
          @foreach($terms as $term)
            <div class="p-4 flex items-start justify-between gap-3">
              <div>
                <p class="font-semibold text-sm">{{ $term->title }}</p>
                <ul class="mt-1.5 space-y-1 text-xs text-light-on-surface-variant list-disc list-inside">
                  @foreach($term->items ?? [] as $item)
                    <li>{{ $item }}</li>
                  @endforeach
                </ul>
              </div>
              <div class="flex items-center gap-1 shrink-0">
                <button
                  type="button"
                  onclick="openEditTermModal(this)"
                  data-action="{{ route('admin.term.update', $term->id) }}"
                  data-title="{{ $term->title }}"
                  data-items="{{ implode("\n", $term->items ?? []) }}"
                  data-active="{{ $term->is_active ? '1' : '0' }}"
                  class="p-1.5 text-light-tertiary hover:bg-light-surface-container-low rounded cursor-pointer"
                  title="Edit syarat"
                >
                  <span class="material-symbols-outlined text-base">edit</span>
                </button>
                <form action="{{ route('admin.term.delete', $term->id) }}" method="POST" data-confirm="Hapus bagian syarat ini?">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="p-1.5 text-light-error hover:bg-light-error-container/50 rounded cursor-pointer" title="Hapus syarat">
                    <span class="material-symbols-outlined text-base">delete</span>
                  </button>
                </form>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Edit FAQ -->
  <div id="edit-faq-modal" class="hidden fixed inset-0 z-50 bg-light-inverse-surface/60 flex items-center justify-center p-4 sm:p-6" role="dialog" aria-modal="true">
    <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant shadow-xl max-w-lg w-full p-6 sm:p-8 flex flex-col gap-4">
      <div class="flex items-center justify-between pb-3 border-b border-light-outline-variant">
        <h3 class="font-headline font-bold text-base">Edit Pertanyaan Umum (FAQ)</h3>
        <button type="button" onclick="closeEditFaqModal()" class="w-8 h-8 rounded-full bg-light-surface-container-low flex items-center justify-center cursor-pointer">
          <span class="material-symbols-outlined text-lg">close</span>
        </button>
      </div>
      <form id="edit-faq-form" method="POST" class="flex flex-col gap-4">
        @csrf
        @method('PUT')
        <label class="flex flex-col gap-1">
          <span class="text-xs font-semibold">Pertanyaan *</span>
          <input type="text" name="question" id="edit-faq-question" required class="rounded border border-light-outline-variant text-sm px-3 py-2">
        </label>
        <label class="flex flex-col gap-1">
          <span class="text-xs font-semibold">Jawaban *</span>
          <textarea name="answer" id="edit-faq-answer" rows="4" required class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
        </label>
        <label class="inline-flex items-center gap-2 text-xs font-semibold">
          <input type="checkbox" name="is_active" id="edit-faq-active" value="1" class="rounded border-light-outline-variant text-light-primary">
          <span>Tampilkan FAQ ini di website</span>
        </label>
        <div class="flex justify-end gap-2 pt-2 border-t border-light-outline-variant">
          <button type="button" onclick="closeEditFaqModal()" class="px-4 py-2 rounded bg-light-surface-container-low border border-light-outline-variant text-xs font-semibold cursor-pointer">Batal</button>
          <button type="submit" class="px-5 py-2 rounded bg-light-primary text-light-on-primary text-xs font-semibold cursor-pointer">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Edit Syarat & Ketentuan -->
  <div id="edit-term-modal" class="hidden fixed inset-0 z-50 bg-light-inverse-surface/60 flex items-center justify-center p-4 sm:p-6" role="dialog" aria-modal="true">
    <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant shadow-xl max-w-lg w-full p-6 sm:p-8 flex flex-col gap-4">
      <div class="flex items-center justify-between pb-3 border-b border-light-outline-variant">
        <h3 class="font-headline font-bold text-base">Edit Syarat &amp; Ketentuan</h3>
        <button type="button" onclick="closeEditTermModal()" class="w-8 h-8 rounded-full bg-light-surface-container-low flex items-center justify-center cursor-pointer">
          <span class="material-symbols-outlined text-lg">close</span>
        </button>
      </div>
      <form id="edit-term-form" method="POST" class="flex flex-col gap-4">
        @csrf
        @method('PUT')
        <label class="flex flex-col gap-1">
          <span class="text-xs font-semibold">Judul Bagian *</span>
          <input type="text" name="title" id="edit-term-title" required class="rounded border border-light-outline-variant text-sm px-3 py-2">
        </label>
        <label class="flex flex-col gap-1">
          <span class="text-xs font-semibold">Poin Syarat &amp; Ketentuan (1 baris per poin) *</span>
          <textarea name="items_text" id="edit-term-items" rows="5" required class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
        </label>
        <label class="inline-flex items-center gap-2 text-xs font-semibold">
          <input type="checkbox" name="is_active" id="edit-term-active" value="1" class="rounded border-light-outline-variant text-light-primary">
          <span>Tampilkan syarat ini di website</span>
        </label>
        <div class="flex justify-end gap-2 pt-2 border-t border-light-outline-variant">
          <button type="button" onclick="closeEditTermModal()" class="px-4 py-2 rounded bg-light-surface-container-low border border-light-outline-variant text-xs font-semibold cursor-pointer">Batal</button>
          <button type="submit" class="px-5 py-2 rounded bg-light-primary text-light-on-primary text-xs font-semibold cursor-pointer">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  function openEditFaqModal(btn) {
    document.getElementById('edit-faq-form').action = btn.getAttribute('data-action');
    document.getElementById('edit-faq-question').value = btn.getAttribute('data-question');
    document.getElementById('edit-faq-answer').value = btn.getAttribute('data-answer');
    document.getElementById('edit-faq-active').checked = btn.getAttribute('data-active') === '1';
    document.getElementById('edit-faq-modal').classList.remove('hidden');
  }
  function closeEditFaqModal() {
    document.getElementById('edit-faq-modal').classList.add('hidden');
  }

  function openEditTermModal(btn) {
    document.getElementById('edit-term-form').action = btn.getAttribute('data-action');
    document.getElementById('edit-term-title').value = btn.getAttribute('data-title');
    document.getElementById('edit-term-items').value = btn.getAttribute('data-items');
    document.getElementById('edit-term-active').checked = btn.getAttribute('data-active') === '1';
    document.getElementById('edit-term-modal').classList.remove('hidden');
  }
  function closeEditTermModal() {
    document.getElementById('edit-term-modal').classList.add('hidden');
  }
</script>
@endpush
