<table>
    <thead>
        <tr>
            <th colspan="22" style="font-size:18px; font-weight:bold; text-align:center;">
                Hasil Seleksi Beasiswa
            </th>
        </tr>
        <tr>
            <th width="5" align="center">No</th>
            <th width="15" align="center">NISN</th>
            <th width="30" align="center">Nama Siswa</th>
            <th width="10" align="center">Kelas</th>
            <th width="30" align="center">Penghasilan (raw)</th>
            <th width="50" align="center">Slip Gaji</th>
            <th width="30" align="center">Tanggungan Keluarga (raw)</th>
            <th width="50" align="center">Kartu Keluarga</th>
            <th width="30" align="center">Tempat Tinggal (raw)</th>
            <th width="50" align="center">Foto Rumah</th>
            <th width="15" align="center">Aset (raw)</th>
            <th width="50" align="center">PKH</th>
            <th width="50" align="center">DTKS</th>
            <th width="50" align="center">SKTM</th>
            <th width="20" align="center">Nilai Penghasilan</th>
            <th width="20" align="center">Nilai Tanggungan</th>
            <th width="20" align="center">Nilai Tempat Tinggal</th>
            <th width="20" align="center">Nilai Aset</th>
            <th width="20" align="center">Nilai Prioritas</th>
            <th width="20" align="center">Hasil Fuzzy (z*)</th>
            <th width="20" align="center">Status</th>
            <th width="20" align="center">Tanggal Proses</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($fuzzy as $data)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $data->sosial_ekonomi->siswa->nisn }}</td>
                <td>{{ $data->sosial_ekonomi->siswa->nama }}</td>
                <td>{{ $data->sosial_ekonomi->siswa->kelas }}</td>
                <td>{{ $data->sosial_ekonomi->jml_penghasilan }}</td>
                <td></td>
                <td>{{ $data->sosial_ekonomi->tanggungan }}</td>
                <td></td>
                @php
                    $label = [
                        'milik' => 'Milik Sendiri',
                        'kontrak' => 'Numpang / Kontrak',
                        'numpang' => 'Tidak Memiliki Rumah'
                    ];
                @endphp
                <td>{{ $label[$data->sosial_ekonomi->tempat_tinggal] }}</td>
                <td></td>
                @php
                    $label = [
                        'motor' => 'Motor',
                        'mobil' => 'Mobil',
                        'emas' => 'Emas',
                        'tanah' => 'Tanah',
                        'sepeda' => 'Sepeda',
                        'tidak_ada' => 'Tidak Memiliki',
                    ];
                @endphp
                <td>{{ $label[$data->sosial_ekonomi->aset] }}</td>
                <td></td>
                <td></td>
                <td></td>
                <td>{{ $data->nilai_penghasilan }}</td>
                <td>{{ $data->nilai_tanggungan }}</td>
                <td>{{ $data->nilai_tempat_tinggal }}</td>
                <td>{{ $data->nilai_aset }}</td>
                <td>{{ $data->nilai_prioritas }}</td>
                <td>{{ $data->hasil_fuzzy }}</td>
                @php
                    $label = [
                        'tidak_layak' => 'Tidak Layak',
                        'layak' => 'Layak'
                    ];
                @endphp
                <td>{{ $label[$data->status] }}</td>
                <td>{{ $data->tgl_proses }}</td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="5"><b>Keterangan</b></th>
        </tr>
        <tr>
            <th colspan="5">Raw : data mentah dari tabel sosial_ekonomi.</th>
        </tr>
        <tr>
            <th colspan="5">Nilai : data hasil mapping crisp → numeric.</th>
        </tr>
        <tr>
            <th colspan="5">Hasil Fuzzy : hasil defuzzifikasi.</th>
        </tr>
    </tfoot>
</table>