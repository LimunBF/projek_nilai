<div>
    <header>
        <h2>Manajemen Mata Pelajaran</h2>
    </header>

    @if ($errors->any())
        <article style="--pico-background-color: var(--pico-del-color); margin-bottom: 1rem;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </article>
    @endif

    @if (session('success'))
        <article style="--pico-background-color: var(--pico-ins-color); margin-bottom: 1rem;">
            {{ session('success') }}
        </article>
    @endif
    @if (session('error'))
        <article style="--pico-background-color: var(--pico-del-color); margin-bottom: 1rem;">
            {{ session('error') }}
        </article>
    @endif


    <form wire:submit.prevent="save">
        <div class="grid">
            <input type="text" wire:model="name" placeholder="Nama Mata Pelajaran (cth: Pemasaran)" required>
            
            <button type="submit">
                @if ($editingSubject)
                    Update Mapel
                @else
                    Simpan Mapel Baru
                @endif
            </button>
        </div>

        @if ($editingSubject)
            <button type="button" class="secondary" wire:click="resetForm">
                Batal Edit
            </button>
        @endif
    </form>

    <hr>

    <figure>
        <table role="grid">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nama Mata Pelajaran</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($subjects as $index => $subject)
                    <tr>
                        <td>{{ $subjects->firstItem() + $index }}</td>
                        <td>{{ $subject->name }}</td>
                        <td>
                            <a href="#" role="button" class="outline" wire:click.prevent="edit({{ $subject->id }})">
                                Edit
                            </a>
                            
                            <a href="#" role="button" class="contrast" 
                               onclick="return confirm('Anda yakin ingin menghapus mapel ini?') || event.stopImmediatePropagation()"
                               wire:click.prevent="delete({{ $subject->id }})">
                                Hapus
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align: center;">Belum ada data mata pelajaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </figure>

    {{ $subjects->links() }}

</div>