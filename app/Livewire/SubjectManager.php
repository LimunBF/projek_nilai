<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Subject; // <-- Import model Subject
use Livewire\WithPagination;

class SubjectManager extends Component
{
    use WithPagination;

    // Properti untuk form (hanya nama)
    public string $name = '';

    // Properti untuk mode edit
    public ?Subject $editingSubject = null;

    // Aturan validasi
    protected function rules()
    {
        return [
            'name' => 'required|string|max:255|unique:subjects,name,' . ($this->editingSubject?->id ?? 'NULL'),
        ];
    }

    // Pesan validasi kustom
    protected $messages = [
        'name.unique' => 'Nama mata pelajaran ini sudah ada.',
    ];

    /**
     * Menyimpan data baru atau update data yang ada
     */
    public function save()
    {
        $this->validate();

        if ($this->editingSubject) {
            // --- Mode Update ---
            $this->editingSubject->update([
                'name' => $this->name,
            ]);
        } else {
            // --- Mode Create (Buat Baru) ---
            Subject::create([
                'name' => $this->name,
            ]);
        }

        // Reset form dan mode edit
        $this->resetForm();
    }

    /**
     * Masuk ke mode edit
     */
    public function edit(Subject $subject)
    {
        $this->editingSubject = $subject;
        $this->name = $subject->name;
    }

    /**
     * Menghapus data mapel
     */
    public function delete(Subject $subject)
    {
        // Cek dulu apakah ada tugas yang pakai mapel ini
        // Kita akan tambahkan relasi 'assignments' di model Subject nanti
        // if ($subject->assignments()->count() > 0) {
        //     session()->flash('error', 'Tidak bisa menghapus mapel. Masih dipakai oleh data tugas.');
        //     return;
        // }

        $subject->delete();
        session()->flash('success', 'Mata pelajaran berhasil dihapus.');
    }

    /**
     * Mereset form ke kondisi awal
     */
    public function resetForm()
    {
        $this->reset(['name', 'editingSubject']);
    }

    /**
     * Merender tampilan (view)
     */
    public function render()
    {
        return view('livewire.subject-manager', [
            // Ambil semua data mapel, urutkan, dan paginasi
            'subjects' => Subject::orderBy('name', 'asc')->paginate(10)
        ]);
    }
}