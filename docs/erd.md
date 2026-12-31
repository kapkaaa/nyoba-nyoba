Penjelasan relasi
1. relasi one to many dari guru ke pelajaran
    di ambil dari id guru lalu di sambungin ke id_guru. Jadi tiap buat pelajaran harus ngisi id_guru, per 1 pelajaran cuman bisa 1 guru, sedangkan 1 guru bisa lebih dari 1 pelajaran

2. relasi one to many dari kelas ke siswa
    di ambil dari id kelas lalu di sambungin ke id_kelas. siswa cuman bisa milih 1 kelas, tapi 1 kelas bisa punya banyak siswa

3. relasi many to many dari kelas ke pelajaran nambah tabel baru
    -id kelas ke id_kelas yang ada di kelas_pelajaran
    -id pelajaran ke id_pelajaran yang ada di kelas_pelajaran
     ini aku buat many to many karena 1 kelas bisa punya banyak pelajaran dan 1 pelajaran bisa buat banyak kelas. pake tabel tambahan karena biar engga susah waktu ngoding crud

4. relasi one to many dari siswa ke nilai
    dari id siswa ke id_siswa yang ada di nilai. tiap siswa punya nilai uts dan uas per mapel

5. relasi one to many dari pelajaran ke nilai
    dari id pelajaran ke id_pelajaran yang di nilai. fungsinya untuk nyambungin nilai uts dan uas siswa ke mata pelajarannya, jadi nilainya engga asal tapi keliatan itu dari pelajaran apa