<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Classroom; // <-- Import model Classroom
use Livewire\WithPagination; // <-- Untuk pagination

class ClassroomManager extends Component
{
    use WithPagination;

    // Properti untuk menampung data dari form
    public string $name = '';
    public string $wali_kelas = '';

    // Properti untuk mode edit
    public ?Classroom $editingClassroom = null;

    // Aturan validasi
    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'wali_kelas' => 'required|string|max:255',
        ];
    }

    /**
     * Menyimpan data baru atau update data yang ada
     */
    public function save()
    {
        $this->validate();

        // ================= PERBAIKAN DI SINI =================
        if ($this->editingClassroom) {
            // --- Mode Update ---
            $this->editingClassroom->update([
                'name' => $this->name,
                'wali_kelas' => $this->wali_kelas,
            ]);
        // =====================================================

        } else {
            // --- Mode Create (Buat Baru) ---
            Classroom::create([
                'name' => $this->name,
                'wali_kelas' => $this->wali_kelas,
            ]);
        }

        // Reset form dan mode edit
        $this->resetForm();
    }

    /**
     * Masuk ke mode edit
     */
    public function edit(Classroom $classroom)
    {
        // ================= PERBAIKAN DI SINI =================
        $this->editingClassroom = $classroom;
        $this->name = $classroom->name;
        $this->wali_kelas = $classroom->wali_kelas;
        // =====================================================
    }

    /**
     * Menghapus data kelas
     */
    public function delete(Classroom $classroom)
    {
        // Cek dulu apakah ada murid di kelas ini (agar aman)
        if ($classroom->students()->count() > 0) {
            session()->flash('error', 'Tidak bisa menghapus kelas. Masih ada data murid di dalamnya.');
            return;
        }

        $classroom->delete();
        session()->flash('success', 'Kelas berhasil dihapus.');
    }

    /**
     * Mereset form ke kondisi awal
     */
    public function resetForm()
    {
        $this->reset(['name', 'wali_kelas', 'editingClassroom']);
    }

    /**
     * Merender tampilan (view)
     */
    public function render()
    {
        return view('livewire.classroom-manager', [
            // Ambil semua data kelas, urutkan, dan paginasi (10 per halaman)
            'classrooms' => Classroom::orderBy('name', 'asc')->paginate(10)
        ]);
    }
}