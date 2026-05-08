@extends('layouts.admin')
@section('title', 'Daftar Pendaftar Admin HMIT')

@section('content')
<div class="page-title">📋 Daftar Pendaftar Anggota</div>

<div class="card">
    <div class="card-header">
        Total: {{ $pendaftars->count() }} &nbsp;|&nbsp;
        Diterima: {{ $pendaftars->where('status','diterima')->count() }} &nbsp;|&nbsp;
        Pending: {{ $pendaftars->where('status','pending')->count() }}
    </div>
    <div class="card-body">
        @if($pendaftars->isEmpty())
            <div class="empty-state">
                <div class="icon">📭</div>
                <p>Belum ada pendaftar saat ini.</p>
            </div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>NIM</th>
                        <th>Angkatan</th>
                        <th>WhatsApp</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendaftars as $index => $p)
                    <tr>
                        <td style="color:#aaa">{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $p->nama }}</strong><br>
                            <small style="color:#aaa">{{ $p->alamat }}</small>
                        </td>
                        <td>{{ $p->nim }}</td>
                        <td>{{ $p->angkatan }}</td>
                        <td>📱 {{ $p->whatsapp }}</td>
                        <td>
                            @if($p->status === 'diterima')
                                <span class="badge badge-diterima">✅ Diterima</span>
                            @else
                                <span class="badge badge-pending">⏳ Pending</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-btns">
                                @if($p->status === 'pending')
                                <form action="{{ route('admin.acc', $p->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-success" onclick="return confirm('Terima pendaftaran {{ $p->nama }}?')">✅ ACC</button>
                                </form>
                                @endif
                                <form action="{{ route('admin.delete', $p->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-danger" onclick="return confirm('Hapus pendaftaran {{ $p->nama }}?')">🗑️ Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection