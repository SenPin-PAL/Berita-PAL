@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="dashboard-widgets">
        <div class="widget">
            <h3>Manajemen Berita</h3>
            <p>Di sini Anda bisa menambah, mengubah, atau menghapus berita.</p>
            <a href="#" class="btn-primary">Kelola Berita</a>
        </div>
        <div class="widget">
            <h3>Manajemen Announcement</h3>
            <p>Kelola pengumuman dan himbauan untuk ditampilkan di situs.</p>
            <a href="#" class="btn-primary">Kelola Announcement</a>
        </div>
        <div class="widget">
            <h3>Manajemen Majalah</h3>
            <p>Upload dan kelola majalah internal perusahaan.</p>
            <a href="#" class="btn-primary">Kelola Majalah</a>
        </div>
        <div class="widget">
            <h3>Tata Letak</h3>
            <p>Ubah dan sesuaikan tampilan halaman depan dan halaman lainnya.</p>
            <a href="#" class="btn-primary">Kelola Layout</a>
        </div>
    </div>
@endsection