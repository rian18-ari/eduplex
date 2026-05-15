<!DOCTYPE html>
<html>
<head>
    <title>Laporan Hasil Belajar (Rapor)</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; line-height: 1.6; }
        .header { text-align: center; border-bottom: 2px solid #000; margin-bottom: 20px; }
        .student-info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .footer { margin-top: 50px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>RAPOR SEMESTER</h2>
        <h3>SISTEM INFORMASI SEKOLAH</h3>
    </div>

    <div class="student-info">
        <p><strong>Nama Siswa:</strong> {{ $student->user->name }}</p>
        <p><strong>NISN:</strong> {{ $student->nisn }}</p>
        <p><strong>Kelas:</strong> {{ $student->class->name }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Mata Pelajaran</th>
                <th>Tipe</th>
                <th>Nilai</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($grades as $index => $grade)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $grade->subject->name }}</td>
                <td>{{ $grade->type }}</td>
                <td>{{ $grade->score }}</td>
                <td>{{ $grade->comments }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ $date }}</p>
        <br><br>
        <p>Wali Kelas,</p>
        <br><br>
        <p>____________________</p>
    </div>
</body>
</html>
