<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px; color: #333; }
        h1 { text-align: center; color: #2c3e50; margin-bottom: 30px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .card { background: #fff; margin-bottom: 30px; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; text-align: left;}
    </style>
</head>
<body>

<div class="container">
    <h1>Dashboard</h1>

    <!-- Users -->
   <h3>User Baru</h3>

    @if ($errors->any())
        <div style="color:red">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="card" action="{{ route('users.store') }}" method="POST">
        @csrf
        <label>Nama</label>
        <input type="text" name="nama" value="{{ old('nama') }}" required>

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Nohp</label>
        <input type="number" name="nohp" value="{{ old('nohp') }}" required>

        <label>Jenis Olahraga</label>
        <input type="text" name="olahraga" value="{{ old('olahraga') }}" required>

        <button type="submit">Kirim</button>
    </form>

    <div class="card">
        <h2>Data User</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>No. HP</th>
                    <th>Olahraga</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $user->user_id }}</td>
                    <td>{{ $user->nama }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->password }}</td>
                    <td>{{ $user->nohp }}</td>
                    <td>{{ $user->olahraga }}</td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;">Belum ada data user.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- JenisLapangan -->
    <div class="card">
        <h2>Data Jenis Lapangan</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Jenis</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jenislapangans as $jenis)
                <tr>
                    <td>{{ $jenis->sport_id}}</td>
                    <td>{{ $jenis->nama_lapangan }}</td> 
                    <td>{{ $jenis->deskripsi }}</td>
                </tr>
                @empty
                <tr><td colspan="3" style="text-align:center;">Belum ada data jenis lapangan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Lapangan -->
    <div class="card">
        <h2>Data Lapangan</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Sport_ID</th>
                    <th>Nama Lapangan</th>
                    <th>Lokasi</th>
                    <th>Harga/Jam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lapangans as $lapangan)
                <tr>
                    <td>{{ $lapangan->lapangan_id }}</td>
                    <td>{{ $lapangan->sport_id }}</td>
                    <td>{{ $lapangan->nama_lapangan }}</td>
                    <td>{{ $lapangan->lokasi }}</td>
                    <td>Rp {{ number_format((float) $lapangan->harga_per_jam, 0, ',', '.') }}</td>
                    <td>
                        <span>
                            {{ $lapangan->status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td>Belum ada data lapangan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- 4. Tabel Booking -->
     <h3>Add Booking dari user baru</h3>
    <form class="card" action="{{ route('booking.store') }}" method="POST">
        @csrf

        <label>Pilih User:</label>
        <select name="user_id" required>
            <option value="">-- Pilih User --</option>
            @foreach($users as $user)
                <option value="{{ $user->user_id }}">{{ $user->nama }}</option>
            @endforeach
        </select>

        <label>Pilih Lapangan:</label>
        <select name="lapangan_id" id="lapangan_id" class="form-control" required>
            <option value="">-- Pilih Lapangan --</option>
            @foreach($lapangans as $lapangan)
                <option value="{{ $lapangan->lapangan_id }}">            
                    {{ $lapangan->nama_lapangan }} - Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}
                </option>
            @endforeach
        </select>
        
        <label>Tanggal Main:</label>
        <input type="date" name="tanggal_booking" required>

        <label>Jam Mulai:</label>
        <input type="time" name="jam_mulai" required>

        <label>Jam Selesai:</label>
        <input type="time" name="jam_selesai" required>

        <button type="submit">Pesan Lapangan</button>
    </form>
    <div class="card">
        <h2>Data Booking</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User iD</th>
                    <th>Olahraga ID</th>
                    <th>Tanggal</th>
                    <th>Jam Mulai</th>
                    <th>Jam Selesai</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    <td>{{ $booking->booking_id }}</td>
                    <td>{{ $booking->user_id }}</td>
                    <td>{{ $booking->lapangan_id }}</td>
                    <td>{{ $booking->tanggal_booking }}</td>
                    <td>{{ $booking->jam_mulai }} </td>
                    <td>{{ $booking->jam_selesai }}</td>
                    <td>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                    <td>
                        <span>
                            {{ $booking->status_booking }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;">Belum ada data booking.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>