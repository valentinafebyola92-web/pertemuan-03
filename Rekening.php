<?php

declare(strict_types=1);

class Rekening
{
    private string $nomor;
    private string $pemilik;
    private float $saldo = 0.0;

    /** @var list<string> */
    private array $riwayat = [];

    public function __construct(string $nomor, string $pemilik, float $saldoAwal = 0.0)
    {
        $this->nomor = $nomor;
        $this->pemilik = $pemilik;

        if ($saldoAwal > 0) {
            $this->saldo = $saldoAwal;
            $this->riwayat[] = "Saldo awal: {$saldoAwal}";
        }
    }

    public function getNomor(): string
    {
        return $this->nomor;
    }

    public function getPemilik(): string
    {
        return $this->pemilik;
    }

    public function setor(float $jumlah): bool
    {
        if ($jumlah <= 0) {
            return false;
        }

        $this->saldo += $jumlah;
        $this->riwayat[] = "Setor: +{$jumlah} | Saldo: {$this->saldo}";

        return true;
    }

    public function tarik(float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }

        $this->saldo -= $jumlah;
        $this->riwayat[] = "Tarik: -{$jumlah} | Saldo: {$this->saldo}";

        return true;
    }

    public function transfer(Rekening $tujuan, float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }

        $this->saldo -= $jumlah;
        $this->riwayat[] = "Transfer ke {$tujuan->getNomor()} ({$tujuan->getPemilik()}): -{$jumlah} | Saldo: {$this->saldo}";

        $tujuan->saldo += $jumlah;
        $tujuan->riwayat[] = "Transfer dari {$this->nomor} ({$this->pemilik}): +{$jumlah} | Saldo: {$tujuan->saldo}";

        return true;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    /** @return list<string> */
    public function getRiwayat(): array
    {
        return $this->riwayat;
    }
}
