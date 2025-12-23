<?php

namespace App\Mail;

use App\Models\Pesan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BalasanPesan extends Mailable
{
    use Queueable, SerializesModels;

    public $pesan;
    public $balasan;

    public function __construct(Pesan $pesan, $balasan)
    {
        $this->pesan = $pesan;
        $this->balasan = $balasan;
    }

    public function build()
    {
        return $this->subject('Balasan dari Pesan Anda')
                    ->view('emails.balasan')
                    ->with([
                        'nama' => $this->pesan->nama,
                        'balasan' => $this->balasan,
                    ]);
    }
}