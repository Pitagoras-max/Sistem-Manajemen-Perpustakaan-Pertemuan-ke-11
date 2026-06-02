<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Buku;

class BukuCard extends Component
{
    /**
     * Object buku yang akan ditampilkan pada card.
     *
     * @var Buku
     */
    public Buku $buku;

    /**
     * Apakah tombol aksi (Detail, Edit) ditampilkan.
     *
     * @var bool
     */
    public bool $showActions;

    /**
     * Create a new component instance.
     *
     * @param  Buku  $buku
     * @param  bool  $showActions
     */
    public function __construct(Buku $buku, bool $showActions = true)
    {
        $this->buku        = $buku;
        $this->showActions = $showActions;
    }

    /**
     * Helper: kembalikan warna badge berdasarkan kategori buku.
     */
    public function kategoriColor(): string
    {
        return match ($this->buku->kategori) {
            'Programming'  => 'primary',
            'Database'     => 'success',
            'Web Design'   => 'info',
            'Networking'   => 'warning',
            'Data Science' => 'danger',
            default        => 'secondary',
        };
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.buku-card');
    }
}
