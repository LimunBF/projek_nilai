<div>
    <header>
        <h2>Manajemen Kelas</h2>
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
            <input type="text" wire:model="name" placeholder="Nama Kelas (cth: X PM 1)" required>
            <input type="text" wire:model="wali_kelas" placeholder="Nama Wali Kelas (cth: Eka Hadiani, S.Pd)" required>
        </div>
        
        <button type="submit">
            @if ($editingClassroom)
                Update Kelas
            @else
                Simpan Kelas Baru
            @endif
        </button>

        @if ($editingClassroom)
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
                    <th scope="col">Nama Kelas</th>
                    <th scope="col">Wali Kelas</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($classrooms as $index => $classroom)
                    <tr>
                        <td>{{ $classrooms->firstItem() + $index }}</td>
                        <td>{{ $classroom->name }}</td>
                        <td>{{ $classroom->wali_kelas }}</td>
                        <td>
                            <a href="#" role="button" class="outline" wire:click.prevent="edit({{ $classroom->id }})">
                                Edit
                            </a>
                            
                            <a href="#" role="button" class="contrast" 
                               onclick="return confirm('Anda yakin ingin menghapus kelas ini?') || event.stopImmediatePropagation()"
                               wire:click.prevent="delete({{ $classroom->id }})">
                                Hapus
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center;">Belum ada data kelas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </figure>

    {{ $classrooms->links() }}

</div>