# **SKRIPSI** 

**RANCANG BANGUN WEBGIS PEMETAAN TINGKAT KERAWANAN BEGAL (CURAS) PER KELURAHAN DI KOTA SORONG MENGGUNAKAN** **_ALGORITMA K-MEANS CLUSTERING_** 

Diajukan Sebagai Salah Satu Syarat Untuk Memperoleh Gelar Sarjana Komputer Pada Fakultas Teknik Universitas Muhammadiyah Sorong 



<!-- Start of picture text -->
ape,MUHg<br>rN<br>ee “wih °%<br>2(5O-8x<br>Atea oP oeYS scFs<br>SortRON?w<br><!-- End of picture text -->

**Disusun Oleh:** 

**<u>MARCIANO SAWAEL</u>** 

**NIM. 202255202123** 

**PROGRAM STUDI TEKNIK INFORMATIKA FAKULTAS TEKNIK** 

# **UNIVERSITAS MUHAMMADIYAH SORONG** 

**2026** 

# **LEMBAR PERSETUJUAN SEMINAR PROPOSAL TUGAS AKHIR** 

**RANCANG BANGUN WEBGIS PEMETAAN TINGKAT KERAWANAN BEGAL (CURAS) PER KELURAHAN DI KOTA SORONG MENGGUNAKAN** **_ALGORITMA K-MEANS CLUSTERING_** 

Diajukan Sebagai Salah Satu Syarat Untuk Memperoleh Gelar Sarjana Komputer Pada Fakultas Teknik Universitas Muhammadiyah Sorong 

## **Disusun Oleh:** 

## **<u>MARCIANO SAWAEL</u>** 

**NIM. 202255202123** 



<!-- Start of picture text -->
aps MUAg<br>S i %.%<br>a why “eZ.<br>ways a A ae<br>2V=6B= B=<br>Zi ASA g ><br>2X PY z=<br>* oot<br>OrRoW<br><!-- End of picture text -->

**Menyetujui, Menyetujui, Dosen Pembimbing 1 Dosen Pembimbing 2** 

**<u>Ir. H. Ir man Amri, S.T., M.T., IPM Ermin, S.Kom., M.Kom</u>** 

## **Mengetahui, Ketua Program Studi Teknik Informatika Universitas Muhammadiyah Sorong** 

**<u>Dewi Astria Faroek, S.Kom., M.Kom</u> NIDN. 1402069601** 

ii 

## **KATA PENGANTAR** 

Puji syukur penulis panjatkan kepada Tuhan Yesus Kristus, Juru Selamat yang Maha Besar dan Mulia, atas kasih karunia dan penyertaan-Nya yang luar biasa, dapat senantiasa memelihara penulis dari segala rintangan kehidupan hingga dapat menyelesaikan penelitian ini. Proposal ini disusun sebagai tugas akhir dan syarat guna memperoleh derajat S-1 pada Program Studi Teknik Informatika, Fakultas Teknik Universitas Muhammadiyah Sorong dengan judul “RANCANG BANGUN WEBGIS PEMETAAN TINGKAT KERAWANAN BEGAL (CURAS) PER KELURAHAN DI KOTA SORONG MENGGUNAKAN _ALGORITMA K- MEANS CLUSTERING_ ” 

Penulis menyadari bahwa perjalanan ini tidak dilalui seorang diri. Banyak pihak yang telah memberikan dukungan, bimbingan, serta doa yang tak ternilai harganya. Oleh karena itu, dengan kerendahan hati, penulis ingin menyampaikan ucapan terima kasih yang tulus kepada: 

1. **Bapak Assoc. Prof. Dr. H. Muhammad Ali, MM., MH,** selaku Rektor Universitas Muhammadiyah Sorong yang telah memberikan kesempatan kepada peneliti untuk menuntun ilmu Pendidikan di Kampus Universitas Muhammadiyah Sorong. 

2. **Ibu Dewi Astria Faroek, S.Kom., M.Kom,** selaku Ketua Program Studi Teknik Informatika Universitas Muhammadiyah Sorong, atas arahan, dukungan, serta kebijakan yang memudahkan penulis dalam menempuh studi. 

3. **Dosen Pembimbing I Bapak Ir. H. Irman Amri, S.T., M.T., IPM.** dan Dosen **Pembimbing II Bapak Ermin, S.Kom., M.Kom,** terima kasih telah 

iii 

meluangkan waktunya dan membantu dalam membimbing penulis agar dapat menyelesaikan penelitian ini. 

4. **Ibu Tercinta Almh. Wehelmina Narua,** terima kasih atas kasih sayang, doa, dan pengorbanan yang begitu besar. Walaupun ibu telah berpulang, cinta dan didikan ibu akan selalu hidup di hati penulis dan menjadi semangat dalam setiap langkah kehidupan. 

5. **Bapa Tercinta Alm Mesak Sawael,** terima kasih atas segala cinta, doa, pengorbanan, serta didikan yang telah diberikan semasa hidup. Meski raga tak lagi membersamai langkah ini, kasih sayang nasehatmu akan selalu menjadi kekuatan terbesar bagi penulis untuk menyelesaikan karya ini. 

6. **Bapa Tercinta Reggal Yulius Narua,** terima kasih karena telah menjaga, merawat, dan mendukung penulis dengan penuh kasih. Setiap perhatian, canda, dan semangat yang bapa berikan menjadi kekuatan bagi penulis dalam menyelesaikan penelitian ini. 

7. **Ibu Tercinta Elisabeth Sawaki,** terima kasih atas kasih sayang, perhatian, dan doa yang selalu diberikan kepada penulis. Kehadiran ibu menjadi bagian penting dalam perjalanan penulis hingga dapat menyelesaikan penelitian ini. 

8. **Teman-teman dan saudara tidak sedarah seperjuangan Teknik Informatika Angkatan 2022,** kalian adalah keluarga sekaligus teman terbaik sepanjang masa. Terima kasih atas solidaritas dan kehangatan yang kita bagi selama ini. 

Penulis menyadari bahwa usulan penelitian ini masih jauh dari kata sempurna. Oleh karena itu, kritik dan saran yang membangun sangat penulis harapkan. Akhir kata, semoga penelitian ini dapat memberikan manfaat bagi perkembangan ilmu 

iv 

## pengetahuan, khususnya di bidang Teknik Informatika. 

Sorong,  November 2026 

Penulis 

Marciano Sawael 

v 

## **DAFTAR ISI** 

|COVER.....|..................................................................................................................i|
|---|---|
|LEMBAR P|ERSETUJUAN.......................................................................................ii|
|KATA PEN|GANTAR..............................................................................................iii|
|DAFTAR I|SI.............................................................................................................vi|
|DAFTAR G|AMBAR..............................................................................................viii|
|DAFTAR T|ABEL.....................................................................................................ix|
|BAB I PEN|DAHULUAN..........................................................................................1|
|1.1<br>La|tar Belakang.............................................................................................1|
|1.2<br>Ru|musan Masalah........................................................................................5|
|1.3<br>Tu|juan Penelitian.........................................................................................6|
|1.4<br>Ba|tasan Masalah..........................................................................................6|
|1.5<br>Sis|tematika Penulisan..................................................................................8|
|BAB II LA|NDASAN TEORI..................................................................................10|
|2.1<br>_Sta_|_te Of The Art_.........................................................................................10|
|2.2<br>Pe|nelitian Terkait.......................................................................................11|
|2.3<br>Ka|jian Pustaka...........................................................................................22|
|2.3.1|Kejahatan Begal/Pencurian dengan Kekerasan (CURAS).................22|
|2.3.2|Pemetaan............................................................................................22|
|2.3.3|Sistem Informasi.................................................................................23|
|2.3.4|_Geographic Information System_(GIS)...............................................24|
|2.3.5|_WebGIS_...............................................................................................26|
|2.3.6|_K-Means Clustering_...........................................................................26|
|2.3.7|Normalisai Data..................................................................................28|
|2.3.8|Evaluasi Hasil Clustering...................................................................29|
|2.3.9|Peta Choropleth..................................................................................30|
|2.3.10|Format Data Spasial GeoJSON dan Shapefile...................................31|
|2.3.11|Kriminologi Spasial............................................................................31|
|2.4<br>Te|knologi Pengembangan.........................................................................33|
|2.4.1|HTML.................................................................................................33|
|2.4.2|CSS (Cascading Style Sheets)............................................................34|
|2.4.3|_JavaScript_...........................................................................................35|
|2.4.4|_Leaftlet_js............................................................................................36|
|2.4.5|PHP.....................................................................................................37|
|2.5.6|MySQL...............................................................................................38|



vi 

|2.4.7|_Visual Studio Code_.............................................................................39|
|---|---|
|2.4.8|Metode Prototype...............................................................................40|
|2.4.9|_Unified Modeling Language_(UML)..................................................41|
|2.4.10|_BlackBox Testing_................................................................................45|
|2.4.11|_System Usability Scale_(SUS).............................................................46|
|BAB III ME|TODOLOGI PENELITIAN.................................................................48|
|3.1<br>Lo|kasi dan Waktu Penelitian.....................................................................48|
|3.1.1|Lokasi Penelitian................................................................................48|
|3.1.2|Waktu Penelitian................................................................................48|
|3.2<br>Ta|hapan Penelitian.....................................................................................50|
|3.2.1|Alur Penelitian....................................................................................50|
|3.2.2|Identifikasi Masalah...........................................................................50|
|3.2.3|Pengumpulan Data.............................................................................51|
|3.2.4|Analisis Data......................................................................................53|
|3.2.5|Pengembangan Sistem Metode Prototype..........................................70|
|3.2.6|Pengujian dan Validasi Sistem...........................................................89|
|DAFTAR P|USTAKA...............................................................................................93|



vii 

## **DAFTAR GAMBAR** 

|Gambar 2. 1_State Of The Art_...................................................................................10|
|---|
|Gambar 2. 2 PHP......................................................................................................38|
|Gambar 2. 3 Metode_Prototype_................................................................................41|
|Gambar 2. 4_Black Box Testing_................................................................................46|
|Gambar 3. 1 Lokasi Penelitian.................................................................................48|
|Gambar 3. 2 Alur Penelitian.....................................................................................50|
|Gambar 3. 3_Flowchart_............................................................................................78|
|Gambar 3. 4_Use Case Diagram_..............................................................................81|
|Gambar 3. 5_Activity Diagram_.................................................................................83|
|Gambar 3. 6_User Interface_......................................................................................86|
|Gambar 3. 7_Dashboard admin_................................................................................87|



viii 

## **DAFTAR TABEL** 

|Tabel 2. 1 Penelitian terdahulu..............................................................................21|
|---|
|Tabel 2. 2 Use Case Diagram.................................................................................42|
|Tabel 2. 3 Activity Diagram..................................................................................43|
|Tabel 2. 4 Flowchart..............................................................................................44|
|Tabel 2. 5 SUS......................................................................................................47|
|Tabel 3. 1 Kegiatan Penelitian...............................................................................49|
|Tabel 3. 2 Variabel.................................................................................................57|
|Tabel 3. 3 Data sampel simulasi (nilai awal).........................................................64|
|Tabel 3. 4 Hasil normalisasi Min-Max data sampel..............................................64|
|Tabel 3. 5 Perhitungan peluang pemilihan centroid K-Means++..........................65|
|Tabel 3. 6 Centroid awal hasil K-Means++...........................................................66|
|Tabel 3. 7 Jarak Euclidean dan keanggotaan cluster pada iterasi pertama............66|
|Tabel 3. 8 Centroid baru hasil iterasi pertama.......................................................67|
|Tabel 3. 9 Skenario pengujian................................................................................90|



ix 

## **BAB I** 

## **PENDAHULUAN** 

## **1.1 Latar Belakang** 

Kota Sorong merupakan pusat utama pertumbuhan ekonomi, perdagangan, jasa, pendidikan, dan transportasi di Provinsi Papua Barat Daya. Sebagai ibu kota provinsi sekaligus gerbang menuju bagian barat Papua, Kota Sorong memainkan peran penting dalam mendukung kegiatan masyarakat serta pergerakan orang dari berbagai daerah. Kondisi ini menjadikan Kota Sorong sebagai salah satu daerah dengan tingkat mobilitas tinggi, baik untuk kegiatan ekonomi, pendidikan, maupun kegiatan sosial. Seiring dengan perkembangan tersebut, populasi Kota Sorong terus meningkat setiap tahunnya. Menurut data Badan Pusat Statistik (BPS) Kota Sorong, jumlah penduduk mencapai 294.978 jiwa pada tahun 2023, meningkat menjadi 298.742 jiwa pada tahun 2024, dan naik lagi menjadi 302.452 jiwa pada tahun 2025. Peningkatan populasi ini mencerminkan semakin berkembangnya aktivitas dan dinamika kehidupan masyarakat di Kota Sorong, tetapi tidak secara langsung menunjukkan peningkatan tindak kriminalitas. 

Perkembangan aktivitas dengan tingkat mobilitas masyarakat yang tinggi membuat Kota Sorong menghadapi tantangan dalam menjaga keamanan dan ketertiban masyarakat. Salah satu permasalahan keamanan yang menjadi perhatian dalam penelitian ini adalah begal, yang dikategorikan sebagai pencurian dengan kekerasan (CURAS). Aksi begal tersebut dapat mengakibatkan kerugian materiil dan mengancam keselamatan para korban. Oleh karena itu, informasi mengenai persebaran kasus begal menjadi salah satu aspek yang perlu diperhatikan dalam mendukung upaya pencegahan dan penanganan kasus oleh pemerintah daerah 

x 

maupun aparat keamanan. 

Berdasarkan data Polresta Sorong Kota, tercatat 40 kasus begal yang dikategorikan sebagai pencurian dengan kekerasan (CURAS) pada tahun 2023, dengan 37 kasus berhasil diselesaikan. Jumlah tersebut menurun menjadi 37 kasus pada tahun 2024 dengan 35 kasus terselesaikan, kemudian menjadi 31 kasus pada tahun 2025 dengan 21 kasus terselesaikan. Sementara itu, pada tahun 2026 tercatat 21 kasus dengan 8 kasus terselesaikan hingga tanggal terakhir pencatatan data. Data tersebut menunjukkan bahwa jumlah kasus CURAS pada tahun 2023 hingga 2025 mengalami penurunan. Meskipun demikian, kasus CURAS masih tercatat di Kota Sorong sehingga informasi mengenai persebaran kasus dan tingkat kerawanan pada setiap kelurahan tetap diperlukan sebagai bahan pendukung upaya pencegahan. Untuk memperoleh gambaran yang lebih terarah, data kasus tersebut perlu dianalisis berdasarkan lokasi kejadian dan dikelompokkan sesuai dengan unit wilayah penelitian, yaitu kelurahan di Kota Sorong. 

Sistem Informasi Geografis (SIG) merupakan teknologi yang dapat digunakan untuk mengelola, menganalisis, dan menyajikan informasi berdasarkan lokasi geografis. Berdasarkan kondisi yang menjadi perhatian dalam penelitian ini, masyarakat Kota Sorong umumnya mengetahui kejadian begal yang dikategorikan sebagai pencurian dengan kekerasan (CURAS) melalui pemberitaan media. Informasi tersebut membantu masyarakat mengetahui kejadian yang telah diberitakan, tetapi belum memberikan gambaran menyeluruh mengenai persebaran kasus CURAS dan tingkat kerawanan pada setiap kelurahan di Kota Sorong. Akibatnya, masyarakat belum memiliki informasi spasial yang mudah dipahami untuk mengetahui perbedaan tingkat kerawanan CURAS antarwilayah. Oleh karena 

xi 

itu, diperlukan suatu Sistem Informasi Geografis berbasis web yang menyajikan informasi tingkat kerawanan CURAS per kelurahan dalam bentuk peta digital. Melalui peta tersebut, masyarakat diharapkan dapat mengenali tingkat kerawanan pada setiap kelurahan, sedangkan aparat keamanan dan pihak terkait dapat memanfaatkan informasi yang dihasilkan sebagai bahan pendukung dalam mempertimbangkan langkah pencegahan serta penentuan prioritas patroli. 

Agar informasi yang disajikan tidak hanya berupa jumlah kasus atau lokasi kejadian, diperlukan metode analisis yang dapat mengelompokkan kelurahan berdasarkan karakteristik data CURAS. Algoritma K-Means Clustering digunakan dalam penelitian ini untuk mengelompokkan kelurahan di Kota Sorong berdasarkan karakteristik data kasus CURAS. Algoritma ini mengelompokkan objek ke dalam sejumlah cluster berdasarkan kemiripan karakteristik data yang digunakan. Dalam penerapannya, setiap kelurahan menjadi objek pengelompokan, sedangkan variabel yang digunakan ditentukan berdasarkan ketersediaan dan relevansi data CURAS. Sebelum proses pengelompokan dilakukan, data terlebih dahulu melalui tahap prapemrosesan agar sesuai dengan kebutuhan analisis. Hasil pengelompokan selanjutnya diinterpretasikan ke dalam tiga kategori tingkat kerawanan, yaitu rendah, sedang, dan tinggi. Untuk mengetahui kualitas hasil pengelompokan, dilakukan evaluasi terhadap cluster yang terbentuk sebelum hasilnya digunakan dalam pemetaan. 

Hasil pengelompokan tersebut selanjutnya disajikan melalui Sistem Informasi Geografis berbasis web (WebGIS) dengan memanfaatkan data spasial berupa batas administrasi kelurahan di Kota Sorong. Data spasial tersebut digunakan untuk menampilkan kategori tingkat kerawanan setiap kelurahan dalam bentuk peta 

xii 

digital. Melalui peta tersebut, pengguna dapat melihat persebaran kategori tingkat kerawanan antarkelurahan secara lebih mudah dan memperoleh gambaran spasial mengenai kasus CURAS berdasarkan hasil analisis. Sistem ini diharapkan dapat membantu masyarakat memperoleh informasi mengenai tingkat kerawanan wilayah serta menyediakan informasi pendukung bagi aparat keamanan dan pihak terkait dalam mempertimbangkan upaya pencegahan. 

Penelitian yang dilakukan oleh (Jane et al., 2026) berfokus pada analisis persebaran kriminalitas di Davao City periode 2020–2025 menggunakan Sistem Informasi Geografis (SIG) untuk mengidentifikasi konsentrasi kejadian kriminalitas sebagai dasar penentuan prioritas patroli. (Karim et al., 2024) mengembangkan sistem pemetaan daerah rawan kejahatan berbasis web di Kecamatan Samarinda Seberang dan Loa Janan Ilir dengan menggunakan teknik skoring berdasarkan riwayat kejahatan, tutupan lahan, dan kondisi penerangan jalan. Sementara itu, (Risawandi & Afrillia, 2022) menerapkan algoritma K-Means Clustering untuk mengelompokkan wilayah berdasarkan tingkat kerawanan kriminalitas di Lhokseumawe dan menyajikan hasilnya melalui peta SIG interaktif. Meskipun ketiga penelitian tersebut membahas pemetaan kriminalitas, terdapat perbedaan pada objek kajian, metode analisis, dan wilayah penelitian. Penelitian jane et al. berfokus pada analisis konsentrasi kriminalitas, Karim et al. menggunakan teknik skoring untuk memetakan kerawanan kejahatan, sedangkan Risawandi dan Afrillia menerapkan K- Means untuk pengelompokan wilayah berdasarkan data kriminalitas. Berdasarkan penelitian tersebut, celah yang diangkat dalam penelitian ini adalah penerapan algoritma K-Means Clustering untuk memetakan tingkat kerawanan begal yang dikategorikan sebagai pencurian dengan kekerasan (CURAS) pada tingkat kelurahan 

xiii 

di Kota Sorong. Penelitian ini mengembangkan WebGIS yang menyajikan hasil pengelompokan ke dalam kategori rendah, sedang, dan tinggi agar informasi kerawanan dapat dipahami masyarakat serta menjadi informasi pendukung bagi pihak terkait dalam menentukan prioritas pencegahan dan patroli. 

Berdasarkan permasalahan serta kesenjangan penelitian yang telah diuraikan, diperlukan suatu Sistem Informasi Geografis berbasis web yang mampu memetakan wilayah rawan begal berdasarkan data kasus yang dikategorikan sebagai pencurian dengan kekerasan (CURAS) di Kota Sorong. Penelitian ini menerapkan metode K- Means Clustering untuk mengelompokkan wilayah ke dalam kategori tingkat kerawanan rendah, sedang, dan tinggi. Hasil pengelompokan tersebut kemudian divisualisasikan melalui Sistem Informasi Geografis berbasis web dalam bentuk peta digital yang menampilkan tingkat kerawanan pada setiap kelurahan. Dengan demikian, penelitian ini diharapkan dapat menghasilkan informasi spasial mengenai tingkat kerawanan begal yang dapat dimanfaatkan sebagai pendukung upaya pencegahan dan pengambilan keputusan oleh pemerintah daerah, aparat keamanan, maupun masyarakat. Oleh karena itu, penelitian ini dilakukan dengan judul “Rancang Bangun WebGIS Pemetaan Tingkat Kerawanan Begal (CURAS) Per Kelurahan di Kota Sorong Menggunakan Algoritma K-Means Clustering. 

## **1.2 Rumusan Masalah** 

Berdasarkan latar belakang yang telah diuraikan, maka rumusan masalah dalam penelitian ini adalah sebagai berikut: 

1. Bagaimana mengelompokkan wilayah rawan begal yang dikategorikan sebagai pencurian dengan kekerasan (CURAS) di Kota Sorong ke dalam tingkat kerawanan rendah, sedang, dan tinggi menggunakan Algortima K-Means 

xiv 

Clustering, serta mengevaluasi kualitas hasil pengelompokan menggunakan Silhouette Coefficient? 

2. Bagaimana merancang dan membangun Sistem Informasi Geografis berbasis web WebGIS untuk memvisualisasikan hasil pengelompokan tingkat kerawanan (CURAS) per kelurahan di Kota Sorong dalam bentuk peta digital? 

## **1.3 Tujuan Penelitian** 

Berdasarkan rumusan masalah yang telah diuraikan, maka tujuan penelitian ini adalah sebagai berikut: 

1. Mengelompokkan wilayah rawan begal yang dikategorikan sebagai pencurian dengan kekerasan (CURAS) di Kota Sorong ke dalam kategori tingkat kerawanan rendah, sedang, dan tinggi menggunakan Algoritma _K-Means Clustering_ berdasarkan data kasus (CURAS) yang diperoleh dari Polresta Sorong Kota. 

2. Merancang dan membangun Sistem Informasi Geografis berbasis _web_ yang mampu memvisualisasikan hasil pengelompokan wilayah rawan begal berdasarkan Algoritma _K-Means Clustering_ dalam bentuk peta digital interaktif di Kota Sorong. 

## **1.4 Batasan Masalah** 

Berikut adalah batasan masalah dalam penelitian ini sebagai berikut: 

1. Penelitian difokuskan pada pemetaan tingkat kerawanan tindak pidana begal yang dikategorikan sebagai pencurian dengan kekerasan (CURAS) di wilayah Kota Sorong. Sistem yang dirancang berupa Sistem Informasi Geografis berbasis web WebGIS. 

xv 

2. Unit analisis pengelompokan adalah kelurahan di Kota Sorong. Setiap kelurahan menjadi objek pengelompokan berdasarkan data kasus (CURAS) yang lokasi kejadiannya dapat diidentifikasi pada wilayah kelurahan tersebut. Berdasarkan <u>data administrasi wilayah pemerintahan Kota Sorong, unit analisis tersebut berjumlah 41 kelurahan yang tersebar di 10 distrik. Setiap kelurahan membentuk satu unit observasi (i = 1, 2, …, 41) yang atribut numeriknya dipetakan ke dalam matriks data berdimensi 41 × 4 sebelum dilakukan normalisasi Min-Max dan pengelompokan menggunakan algoritma K-Means</u> 

3. Periode data kasus (CURAS) yang digunakan adalah tahun 2023 sampai dengan tahun 2026 berjalan, dengan batas akhir pengambilan data. Data utama berupa data kasus (CURAS) yang diperoleh dari Polresta Sorong Kota, <u>Data tahun 2026 merupakan data periode berjalan (belum genap satu tahun) sehingga dikonversi ke dasar satu tahun penuh (annualisasi) sebelum digunakan sebagai variabel. Data jumlah penduduk dari Badan Pusat Statistik (BPS) hanya digunakan sebagai informasi kontekstual dan tidak digunakan sebagai variabel dalam proses pengelompokan.</u> 

4. Variabel yang digunakan dalam proses K-Means Clustering terdiri atas empat <u>variabel deret waktu tahunan, yaitu: (1) X1, jumlah kasus CURAS pada setiap kelurahan tahun 2023; (2) X2, jumlah kasus CURAS tahun 2024; (3) X3, jumlah kasus CURAS tahun 2025; serta (4) X4, jumlah kasus CURAS tahun 2026 yang telah dikonversi ke dasar satu tahun penuh (annualisasi) agar sebanding dengan tahun penuh 2023–2025. Keempat variabel tersebut digunakan untuk mengelompokkan kelurahan berdasarkan pola riwayat jumlah kasus CURAS pada setiap tahun pengamatan. Kategori kerawanan dimaknai berdasarkan</u> 

xvi 

<u>tingkat dan pola riwayat jumlah kasus CURAS tersebut</u> 

5. Metode pengelompokan yang digunakan adalah algoritma K-Means Clustering dengan tiga kelompok cluster. Hasil pengelompokan diinterpretasikan menjadi tingkat kerawanan rendah, sedang, dan tinggi berdasarkan karakteristik masingmasing kelompok. Kualitas hasil pengelompokan dievaluasi menggunakan Silhouette Coefficient, sedangkan penentuan jumlah kelompok dianalisis menggunakan metode Elbow. 

6. Sistem WebGIS memanfaatkan data spasial berupa batas administrasi kelurahan di Kota Sorong yang diperoleh dari Badan Pusat Statistik (BPS) Kota Sorong dalam format GeoJSON atau Shapefile. Data tersebut digunakan untuk menampilkan hasil pengelompokan tingkat kerawanan setiap kelurahan pada peta digital. Informasi yang ditampilkan meliputi nama kelurahan, jumlah kasus (CURAS) yang tercatat, dan kategori tingkat kerawanan berdasarkan hasil pengelompokan 

7. Sistem yang dibangun ditujukan sebagai media informasi dan visualisasi spasial bagi masyarakat, pemerintah daerah, dan aparat keamanan. Sistem tidak dimaksudkan untuk memprediksi kejadian begal pada masa mendatang maupun menentukan secara langsung tindakan penanganan tindak pidana. 

## **1.5 Sistematika Penulisan** 

Untuk mempermudah mengetahui sistematika penelitian tugas akhir ini, maka dapat dibagi menjadi beberapa bab sebagai berikut: 

## **BAB I : PENDAHULUAN** 

Pada bab ini berisi tentang latar belakang, rumusan masalah, tujuan penelitian, batasan masalah dan sistematika penelitian. 

xvii 

## **BAB II : LANDASAN TEORI** 

Pada bab ini berisi kumpulan studi pustaka (landasan teori) yang berhubungan dengan topik tugas akhir yang di harapkan mampu mempermudah dalam memperoleh hasil penelitian. 

## **BAB III : METODOLOGI PENELITIAN** 

Pada bab ini berisikan metode penelitian yang meliputi waktu dan tempat penelitian, tahapan penelitian, alur penelitian 

xviii 

## **BAB II** 

## **LANDASAN TEORI** 

## **2.1** **_State Of The Art_** 

_State of the Art_ (SOTA) merupakan kajian terhadap penelitian-penelitian terdahulu yang digunakan untuk mengetahui perkembangan suatu bidang penelitian. Pada penelitian ini, State of the Art bertujuan untuk mengidentifikasi research gap, menunjukkan posisi penelitian, serta menegaskan kebaruan (novelty) penelitian. Oleh karena itu, bagian ini memuat jurnal-jurnal yang berkaitan dengan Sistem Informasi Geografis (GIS), WebGIS dan pemetaan kriminalitas, serta metode K-Means Clustering sebagai landasan penelitian. 



<!-- Start of picture text -->
aim<br>P| od<br>Sistem—— Informasi Geografs Daerah ‘Pemetaan Data Kriminalitas di Kecamatan Geographic Information System<br> Rawan Krimninalites di Kebupstent ‘Limbur Lubuk MingkuangKabupaten Muaro ‘Mapping of CriminalityVilled Areas in<br>a amb (002-200 fen a eee Badaah ant<br>thee<br>ee<br>—— = ia<br>soeimees | | eevee<br>a<br>sonsne,<br>Sah<br><!-- End of picture text -->

**Gambar 2. 1** **_State Of The Art_** 

xix 

## **2.2 Penelitian Terkait** 

Dalam melakukan penelitian diperlukan berbagai referensi yang dapat dijadikan sebagai acuan untuk mendukung dasar teori, metode, serta pengembangan penelitian yang dilakukan, antara lain sebagai berikut: 

1. Penelitian yang dilakukan oleh (Setiawan & Salam, 2021) melalui artikel berjudul "Sistem Informasi Geografis Daerah Rawan Kriminalitas di Kabupaten Garut". Penelitian ini bertujuan membangun sebuah Sistem Informasi Geografis yang menampilkan setiap tindakan kriminal umum di titik kejadian perkara, dengan fokus pada kasus pencurian kendaraan bermotor menggunakan data tahun 2019 dari Kepolisian Kabupaten Garut. Sistem dikembangkan menggunakan metodologi Rational Unified Process (RUP) dengan tahapan Inception, Elaboration, Construction, dan Transition, serta pemodelan Unified Modelling Language (UML). Hasil penelitian menunjukkan sistem mampu menampilkan titik lokasi kejadian tindak kriminal serta menyediakan kanal bagi masyarakat untuk melaporkan tindak pidana dan menyampaikan kritik-saran kepada kepolisian. Persamaan penelitian tersebut dengan penelitian ini terletak pada penggunaan SIG untuk memetakan wilayah rawan tindak kriminal berbasis titik lokasi kejadian. Perbedaannya, penelitian Setiawan dan Salam berfokus pada kasus pencurian kendaraan bermotor di Garut dengan metodologi RUP tanpa algoritma pengelompokan (clustering) maupun fitur geofence, sedangkan penelitian ini berfokus pada kasus begal di Kota Sorong dengan menerapkan metode K-Means Clustering. Penelitian tersebut penting karena menunjukkan bahwa SIG dapat difungsikan tidak hanya sebagai alat visualisasi titik kriminal, tetapi juga sebagai kanal partisipasi aktif masyarakat dalam pelaporan kejahatan. 

xx 

2. Penelitian yang dilakukan oleh (Sulistina et al., 2025) melalui artikel berjudul “Klasterisasi Wilayah Rawan Kriminalitas di Kota Jambi (2022–2024) Menggunakan Algoritma K-Means” bertujuan mengelompokkan tingkat kerawanan kriminalitas pada 11 kecamatan di Kota Jambi selama periode 2022 –2024. Data penelitian diperoleh dari Polresta Kota Jambi berupa data kasus kejahatan, serta data Badan Pusat Statistik (BPS) Kota Jambi berupa jumlah penduduk, luas wilayah, dan kepadatan penduduk. Penelitian ini menggunakan algoritma K-Means Clustering dengan tahapan prapemrosesan data melalui normalisasi min-max. Penentuan jumlah klaster optimal dievaluasi menggunakan Elbow Method, Silhouette Coefficient, dan Davies–Bouldin Index (DBI), sedangkan konsistensi hasil klaster dievaluasi menggunakan Rand Index. Hasil penelitian menetapkan tiga klaster, yaitu tingkat kriminalitas tinggi, sedang, dan rendah. Evaluasi menggunakan Rand Index menghasilkan nilai 1 pada K = 3 untuk periode 2022–2024. Hasil klasterisasi kemudian divisualisasikan dalam bentuk peta untuk memperlihatkan distribusi tingkat kriminalitas pada setiap kecamatan di Kota Jambi. Persamaan penelitian tersebut dengan penelitian ini terletak pada penggunaan algoritma K-Means Clustering untuk mengelompokkan tingkat kerawanan kriminalitas menjadi beberapa kategori berdasarkan data yang dianalisis. Perbedaannya terletak pada objek dan fokus pengembangan penelitian. Penelitian Sulistina dan rekan-rekan mengkaji kriminalitas secara umum pada tingkat kecamatan di Kota Jambi dengan mempertimbangkan jumlah kejahatan, jumlah penduduk, luas wilayah, dan kepadatan penduduk, sedangkan penelitian ini berfokus pada pemetaan wilayah rawan begal di Kota Sorong melalui pengembangan Sistem Informasi 

xxi 

Geografis berbasis web. Dengan demikian, penelitian tersebut menjadi referensi dalam penerapan algoritma K-Means untuk pengelompokan tingkat kerawanan kriminalitas, sedangkan penelitian ini diarahkan pada penyajian hasil pengelompokan dalam sistem SIG berbasis web agar informasi wilayah rawan begal dapat ditampilkan secara spasial dan lebih mudah diakses oleh masyarakat. 

3. Penelitian yang dilakukan oleh (Abdurrahman et al., 2025) melalui artikel berjudul "Perancangan Sistem Informasi Geografis Wilayah Rawan Pembegalan Menggunakan Metode AAOD". Penelitian ini bertujuan merancang Sistem Informasi Geografis untuk memetakan wilayah rawan pembegalan di Kota Surabaya sekaligus memfasilitasi pelaporan elektronik dan komunikasi antar pengguna. Sistem dirancang menggunakan metode Analysis and Object-Oriented Design (AAOD) dengan pendekatan diagram UML meliputi use-case diagram, activity diagram, sequence diagram, dan class diagram. Hasil penelitian menunjukkan sistem mampu menyediakan peta zona rawan secara real-time, mempercepat proses pelaporan insiden, serta menghasilkan tingkat usability yang tinggi dengan skor rata-rata 98 berdasarkan pengujian menggunakan tool Maze. Persamaan penelitian tersebut dengan penelitian ini terletak pada topik yang diangkat, yaitu perancangan SIG untuk memetakan wilayah rawan tindak pembegalan. Perbedaannya, penelitian Abdurrahman dkk. menitikberatkan pada metode pengembangan sistem berorientasi objek (AAOD) dengan fitur pelaporan elektronik dan forum komunikasi antarpengguna tanpa penerapan algoritma pengelompokan data seperti K-Means, sedangkan penelitian ini menitikberatkan pada 

xxii 

pengelompokan tingkat kerawanan wilayah menggunakan algoritma K-Means Clustering yang diintegrasikan ke dalam SIG berbasis web. Penelitian tersebut penting karena menunjukkan bahwa pendekatan berbasis diagram UML dan pengujian usability dapat menghasilkan sistem pemetaan kriminalitas yang terstruktur, efisien, dan diterima baik oleh pengguna. 

4. Penelitian yang dilakukan oleh (R. S. Siregar et al., 2025) melalui artikel berjudul "Penerapan Geofence pada Sistem Informasi Geografis Pemetaan Daerah Rawan Begal Kriminalitas di Wilayah Polres Medan Belawan". Penelitian ini bertujuan mengembangkan Sistem Informasi Geografis berbasis geofence untuk memetakan dan memantau wilayah rawan begal secara realtime. Sistem dibangun dalam dua platform, yaitu aplikasi web untuk admin dan aplikasi Android untuk masyarakat, dengan jarak antara pengguna dan titik rawan dihitung menggunakan rumus Haversine. Hasil penelitian menunjukkan sistem mampu memberikan notifikasi otomatis ketika pengguna memasuki radius 500 meter dari lokasi rawan, dengan tingkat akurasi mencapai 98,2% dibandingkan perhitungan manual. Persamaan penelitian tersebut dengan penelitian ini terletak pada objek kajian yang sama, yaitu pemetaan wilayah rawan begal berbasis SIG dan aplikasi web. Perbedaannya, penelitian Siregar dkk. menerapkan teknologi geofence dan rumus Haversine untuk deteksi jarak secara real-time tanpa algoritma pengelompokan, sedangkan penelitian ini menerapkan metode K-Means Clustering untuk mengelompokkan tingkat kerawanan wilayah di Kota Sorong. Penelitian tersebut penting karena membuktikan bahwa integrasi teknologi berbasis lokasi mampu mempercepat deteksi dini dan respons terhadap potensi kriminalitas secara real-time. 

xxiii 

5. Penelitian yang dilakukan oleh (Jane et al., 2026) melalui artikel berjudul “Mapping Crime Hotspots in Davao City: A Spatial Analysis”. Penelitian ini bertujuan menganalisis persebaran kriminalitas di Davao City, Filipina, selama periode 2020–2025 menggunakan Sistem Informasi Geografis (SIG) untuk mengidentifikasi konsentrasi kejadian kriminalitas pada tingkat barangay. Penelitian menggunakan pendekatan kuantitatif dengan desain deskriptif dan non-eksperimental, berdasarkan data sekunder yang diperoleh dari Davao City Police Office. Data mencakup delapan jenis tindak kriminalitas, yaitu pemerkosaan, pembunuhan, penganiayaan yang menyebabkan cedera fisik, perampokan, pencurian, serta pencurian kendaraan bermotor roda dua dan roda empat. Data diolah menggunakan Microsoft Excel dan dianalisis menggunakan Quantum Geographic Information System (QGIS) untuk menghasilkan peta persebaran dan hotspot kriminalitas. Hasil penelitian menunjukkan bahwa kejadian kriminalitas terkonsentrasi pada beberapa barangay, dengan Barangay Bucana menjadi salah satu hotspot yang berulang selama periode penelitian. Persamaan penelitian tersebut dengan penelitian ini terletak pada pemanfaatan 

SIG untuk memetakan persebaran kriminalitas berdasarkan wilayah administratif serta menghasilkan informasi spasial yang dapat mendukung upaya pencegahan kejahatan dan penentuan prioritas patroli. Perbedaannya, <u>penelitian Jane et al. berfokus pada analisis spasial untuk mengidentifikasi</u> konsentrasi atau hotspot berbagai jenis kriminalitas menggunakan QGIS, sedangkan penelitian ini berfokus pada pemetaan tingkat kerawanan begal yang dikategorikan sebagai pencurian dengan kekerasan (CURAS) per kelurahan di Kota Sorong dengan menerapkan algoritma K-Means Clustering untuk 

xxiv 

menghasilkan kelompok kerawanan rendah, sedang, dan tinggi, kemudian memvisualisasikannya melalui WebGIS. Penelitian tersebut memberikan kontribusi dalam menunjukkan bahwa pemetaan kriminalitas berbasis SIG dapat mengidentifikasi wilayah dengan konsentrasi kejadian tinggi dan mendukung pengambilan keputusan dalam upaya pencegahan kriminalitas. 

6. Penelitian yang dilakukan oleh (Oktavianus et al., 2023) melalui artikel berjudul "Sistem Informasi Geografis Pemetaan Lokasi Rawan Kriminalitas di Wilayah Hukum Polres Malaka Berbasis Web Menggunakan Metode Rapid Application Development (RAD)". Penelitian ini bertujuan membangun Sistem Informasi Geografis berbasis web yang dapat membantu pihak kepolisian dalam mendata lokasi rawan kriminalitas sekaligus memberikan informasi kepada masyarakat mengenai wilayah yang berpotensi terjadi tindak kejahatan. Sistem dikembangkan menggunakan metode Rapid Application Development (RAD) sehingga proses pengembangan dapat dilakukan dalam waktu relatif singkat dengan pendekatan iteratif. Hasil penelitian menunjukkan bahwa sistem mampu menampilkan lokasi rawan kriminalitas, mengelola data kejadian kriminal, serta mempermudah masyarakat memperoleh informasi mengenai lokasi yang memiliki tingkat risiko kriminalitas tinggi. Persamaan penelitian tersebut dengan penelitian ini terletak pada penggunaan Sistem Informasi Geografis berbasis web sebagai media pemetaan wilayah rawan kriminalitas yang bertujuan mendukung penyampaian informasi kepada masyarakat dan aparat kepolisian. Perbedaannya, penelitian Oktavianus dkk. menggunakan metode Rapid Application Development (RAD) yang berorientasi pada proses pengembangan perangkat lunak tanpa menerapkan algoritma analisis data, sedangkan penelitian ini 

xxv 

memanfaatkan algoritma K-Means Clustering untuk mengelompokkan tingkat kerawanan wilayah berdasarkan data kriminalitas sebelum ditampilkan pada peta digital. Penelitian tersebut menjadi referensi penting karena menunjukkan bahwa pengembangan SIG berbasis web mampu meningkatkan efektivitas pengelolaan dan penyajian data kriminalitas. 

7. Penelitian yang dilakukan oleh (Karim et al., 2024) melalui artikel berjudul "Web-Based Mapping of Crime-Prone Areas in Samarinda Seberang and Loa Janan Ilir Districts, Samarinda City". Penelitian ini bertujuan memetakan daerah rawan kriminalitas di Kota Samarinda menggunakan Sistem Informasi Geografis berbasis web dengan pendekatan teknik skoring terhadap beberapa parameter, yaitu data historis kejahatan, kondisi penerangan jalan, dan tutupan lahan. Hasil analisis menghasilkan tiga kategori tingkat kerawanan, yaitu tidak rawan, rawan, dan sangat rawan, kemudian divisualisasikan dalam bentuk WebGIS. Berdasarkan hasil pengujian kepada pengguna, aplikasi memperoleh tingkat penerimaan sebesar 94,34%, yang menunjukkan bahwa sistem layak digunakan sebagai media informasi wilayah rawan kriminalitas. Persamaan penelitian tersebut dengan penelitian ini terletak pada tujuan untuk memetakan wilayah rawan kriminalitas menggunakan Sistem Informasi Geografis berbasis web sehingga dapat membantu masyarakat mengetahui tingkat kerawanan suatu lokasi. Perbedaannya, penelitian Karim dkk. menggunakan teknik skoring berdasarkan parameter spasial dan historis kejahatan dalam menentukan tingkat kerawanan, sedangkan penelitian ini menggunakan algoritma K-Means Clustering yang melakukan pengelompokan data secara otomatis berdasarkan karakteristik data kriminalitas. Penelitian 

xxvi 

tersebut memberikan kontribusi dalam menunjukkan bahwa integrasi analisis spasial dengan WebGIS mampu menghasilkan informasi yang efektif untuk mendukung upaya pencegahan tindak kriminalitas. 

8. Penelitian yang dilakukan oleh (Risawandi & Afrillia, 2022) melalui artikel berjudul "Geographic Information System Mapping of Criminality Villed Areas in Lhokseumawe Using K-Means Method". Penelitian ini bertujuan membangun Sistem Informasi Geografis untuk memetakan wilayah rawan kriminalitas di Kota Lhokseumawe menggunakan metode K-Means Clustering. Data kriminalitas yang digunakan meliputi kasus penipuan, pencurian, perjudian, penganiayaan, dan pemerkosaan yang diperoleh dari Polres Lhokseumawe. Proses klasifikasi tingkat kerawanan dilakukan menggunakan algoritma K-Means, sedangkan visualisasi spasial memanfaatkan OpenStreetMap dan Quantum GIS untuk menghasilkan peta interaktif wilayah rawan kriminalitas. Hasil penelitian menunjukkan bahwa sistem mampu mengelompokkan tingkat kerawanan setiap wilayah dan menampilkan hasil klasifikasi dalam bentuk peta digital yang dapat dimanfaatkan oleh pihak kepolisian maupun masyarakat sebagai acuan dalam meningkatkan kewaspadaan terhadap tindak kriminalitas. Persamaan penelitian tersebut dengan penelitian ini terletak pada penggunaan algoritma K-Means Clustering yang diintegrasikan ke dalam Sistem Informasi Geografis untuk mengelompokkan tingkat kerawanan wilayah berdasarkan data kriminalitas. Perbedaannya, penelitian Risawandi dan Afrillia menggunakan data kriminalitas umum yang terdiri atas berbagai jenis tindak kejahatan di Kota Lhokseumawe, sedangkan penelitian ini secara khusus berfokus pada tindak 

xxvii 

pidana pencurian dengan kekerasan (CURAS/begal) di Kota Sorong. Selain itu, penelitian ini mengembangkan SIG berbasis web dengan visualisasi hasil pengelompokan wilayah rawan begal yang disesuaikan dengan kondisi dan data kriminalitas Kota Sorong. Penelitian tersebut penting karena membuktikan bahwa penerapan algoritma K-Means pada Sistem Informasi Geografis mampu menghasilkan klasifikasi tingkat kerawanan wilayah secara efektif sehingga informasi yang disajikan menjadi lebih mudah dipahami dan dapat mendukung pengambilan keputusan dalam upaya pencegahan tindak kriminalitas. 

9. Penelitian yang dilakukan oleh (Bekti et al., 2024) melalui artikel berjudul "Sistem Informasi Berbasis Website untuk Pemetaan Wilayah Berdasarkan Clustering Kerentanan Kriminalitas". Penelitian ini bertujuan membangun sistem informasi berbasis website untuk memetakan tingkat kerentanan kriminalitas pada wilayah Daerah Istimewa Yogyakarta, Jawa Tengah, dan Jawa Timur menggunakan kombinasi metode Self-Organizing Mapping (SOM) dan K-Means Clustering. Sistem dibangun menggunakan WordPress CMS dengan dukungan Elementor, sedangkan proses pemetaan memanfaatkan QGIS dan ArcGIS Online untuk menampilkan hasil clustering dalam bentuk peta digital. Hasil penelitian menunjukkan bahwa sistem berhasil menyajikan informasi mengenai tingkat kerentanan kriminalitas melalui fitur edukasi hukum, pelaporan, peta persebaran, dan grafik persebaran sehingga dapat dimanfaatkan oleh masyarakat maupun aparat kepolisian sebagai media informasi dan pendukung upaya pencegahan kriminalitas. Persamaan penelitian tersebut dengan penelitian ini terletak pada penerapan K-Means Clustering dalam sistem informasi berbasis web untuk memetakan tingkat kerawanan 

xxviii 

kriminalitas sehingga menghasilkan informasi spasial yang mudah dipahami oleh pengguna. Perbedaannya, penelitian Bekti dkk. mengombinasikan metode Self-Organizing Mapping (SOM) dan K-Means Clustering dengan cakupan wilayah yang lebih luas, yaitu DIY, Jawa Tengah, dan Jawa Timur, sedangkan penelitian ini hanya menggunakan algoritma K-Means Clustering dengan fokus pada pemetaan wilayah rawan tindak pidana pencurian dengan kekerasan (CURAS/begal) di Kota Sorong. Penelitian tersebut penting karena menunjukkan bahwa integrasi metode clustering dengan sistem informasi berbasis website mampu meningkatkan kualitas penyajian informasi kriminalitas dan mendukung pengambilan keputusan dalam menjaga keamanan masyarakat. 

10. Penelitian yang dilakukan oleh (Watrianthos & Suryadi, 2023) melalui artikel berjudul “Pemetaan Tingkat Kriminalitas di Indonesia: Analisis Spasial dengan Pendekatan SIG pada Tingkat Provinsi”. Penelitian ini bertujuan menggambarkan distribusi tingkat kriminalitas di berbagai provinsi di Indonesia, dengan penekanan pada wilayah Sumatra dan Jawa. Data yang digunakan bersumber dari Badan Pusat Statistik (BPS), berupa jumlah kejadian kriminalitas yang dilaporkan oleh kepolisian daerah selama periode 2010–2020. Penelitian ini menerapkan algoritma K-Means Clustering sebagai metode pembelajaran tanpa pengawasan (unsupervised learning) untuk mengelompokkan provinsi berdasarkan data kriminalitas. Proses pengolahan data dilakukan menggunakan RapidMiner, sedangkan visualisasi hasil pengelompokan spasial dilakukan dengan bantuan Quantum GIS (QGIS). Hasil penelitian menunjukkan bahwa algoritma K-Means mampu mengelompokkan 

xxix 

wilayah ke dalam beberapa klaster berdasarkan tingkat kriminalitas, dengan Bengkulu, Kepulauan Bangka Belitung, dan Banten termasuk dalam kelompok dengan tingkat kriminalitas relatif rendah pada periode pengamatan. Persamaan penelitian tersebut dengan penelitian ini terletak pada penggunaan algoritma K- Means Clustering untuk mengelompokkan data kriminalitas serta pemanfaatan Sistem Informasi Geografis untuk menyajikan hasil analisis dalam bentuk peta. Perbedaannya, penelitian Watrianthos dkk. berfokus pada analisis spasial tingkat kriminalitas berdasarkan data provinsi di Indonesia, khususnya Sumatra dan Jawa, sedangkan penelitian ini berfokus pada pemetaan wilayah rawan begal di Kota Sorong menggunakan SIG berbasis web dengan hasil pengelompokan tingkat kerawanan yang ditampilkan melalui peta digital. Penelitian tersebut menjadi referensi penting karena menunjukkan bahwa algoritma K-Means dapat digunakan untuk mengelompokkan data kriminalitas dan mendukung visualisasi distribusi tingkat kriminalitas secara spasial. 

**Tabel 2. 1 Penelitian terdahulu** 

|Fitur|||||P<br>|enelit<br>|ian<br>|||||
|---|---|---|---|---|---|---|---|---|---|---|---|
||PP|P1|P2|P3|P4|P5|P6|P7|P8|P9|P10|
|GIS||||||||<sup></sup>||||
|_Web_GIS||-|-|-|||||-||-|
|Pemetaan<br>Kriminalitas||||||||||||
|Pemetaan Wilayah<br>Rawan||||||||||||
|Analisis Spasial||||||||||||
|_Clustering_||-||-|-|-|-|-||||



xxx 

|_K-Means_<br>_Clustering_||-||-|-|-|-|-||||
|---|---|---|---|---|---|---|---|---|---|---|---|
|Fokus<br>Begal/Pembegalan|<sup></sup>|-|-|||-|-|-|-|-|-|
|Klasifikasi<br>Kerawanan||-||-|-|-|-|||||
|Peta/Visualisasi<br>Lokasi||||||||||||
|Kriminalitas||||||||||||
|Lokasi Penelitian<br>Kota Sorong||-|-|-|-|-|-|-|-|-|-|



## **2.3 Kajian Pustaka** 

## **2.3.1 Kejahatan Begal/Pencurian dengan Kekerasan (CURAS)** 

Pencurian dengan kekerasan (CURAS) merupakan tindak pidana pencurian yang disertai kekerasan atau ancaman kekerasan terhadap korban. Dalam masyarakat, kejahatan ini sering dikenal dengan istilah begal. CURAS tidak hanya menimbulkan kerugian materi, tetapi juga dapat mengancam keselamatan korban dan menimbulkan rasa tidak aman di masyarakat (Rianda et al, 2024). Oleh karena itu, informasi mengenai persebaran kejadian CURAS penting untuk mendukung upaya pencegahan dan pengendalian tindak kriminal. 

Dalam penelitian ini, data CURAS yang diperoleh dari Polresta Sorong Kota digunakan sebagai dasar pemetaan dan pengelompokan wilayah per kelurahan di Kota Sorong menggunakan algoritma K-Means Clustering untuk menghasilkan kategori tingkat kerawanan rendah, sedang, dan tinggi. 

## **2.3.2 Pemetaan** 

Pemetaan merupakan proses penyajian informasi mengenai suatu objek atau fenomena pada permukaan bumi dalam bentuk visual berupa peta dengan memperhatikan aspek lokasi dan persebaran spasial. Pemetaan berfungsi untuk 

xxxi 

menggambarkan persebaran suatu objek dalam suatu wilayah sehingga informasi spasial dapat lebih mudah dipahami dan dianalisis. Perkembangan teknologi informasi telah mengubah proses pemetaan dari metode konvensional menjadi pemetaan digital yang memanfaatkan Sistem Informasi Geografis (SIG). Penggunaan SIG memungkinkan data spasial dan data atribut diintegrasikan sehingga dapat menghasilkan informasi geografis yang lebih terstruktur dan mudah digunakan dalam proses analisis wilayah. (Suprojo et al., 2021) menunjukkan bahwa pemanfaatan SIG dalam pemetaan dapat menghasilkan informasi geospasial yang terkomputerisasi untuk mendukung pengelolaan informasi wilayah. 

Dalam penelitian ini, pemetaan digunakan untuk memvisualisasikan persebaran lokasi kejadian pencurian dengan kekerasan (CURAS) di Kota Sorong. Data lokasi kejadian akan ditampilkan dalam bentuk peta digital berbasis web dan dikombinasikan dengan hasil analisis K-Means Clustering untuk menghasilkan informasi mengenai klasifikasi wilayah rawan begal berdasarkan tingkat kerawanan rendah, sedang, dan tinggi. 

## **2.3.3 Sistem Informasi** 

Sistem informasi merupakan suatu sistem yang terdiri atas berbagai komponen yang bekerja sama untuk mengumpulkan, mengelola, menyimpan, memproses, dan menyebarkan informasi yang dibutuhkan dalam suatu organisasi. (M.Hafizh, 2021) menjelaskan bahwa sistem informasi merupakan kombinasi antara prosedur kerja, informasi, orang, dan teknologi informasi yang diorganisasikan untuk mencapai tujuan dalam suatu organisasi. Sistem informasi juga melibatkan aktivitas manusia dan teknologi untuk mendukung kegiatan operasional dan manajemen serta menciptakan, mengubah, dan menyebarkan informasi. 

xxxii 

(Adham, 2024) menjelaskan bahwa sistem informasi merupakan serangkaian komponen yang bekerja bersama untuk mengumpulkan, mengelola, menyimpan, memproses, dan menyebarkan informasi yang diperlukan untuk mendukung pengambilan keputusan. Komponen sistem informasi meliputi perangkat keras, perangkat lunak, jaringan, data, manusia, dan prosedur penggunaan. Pemanfaatan sistem informasi dapat membantu pekerjaan yang sebelumnya dilakukan secara manual menjadi lebih mudah, cepat, dan akurat serta mendukung proses pengumpulan, pengolahan, penyimpanan, dan penyebaran informasi secara efektif dan efisien. Berdasarkan uraian tersebut, dalam penelitian ini sistem informasi digunakan sebagai media untuk mengelola data lokasi kejadian pencurian dengan kekerasan (CURAS) di Kota Sorong. Data kejadian dan data wilayah yang dikelola dalam sistem selanjutnya digunakan sebagai masukan dalam proses pengelompokan menggunakan metode K-Means Clustering untuk memperoleh informasi mengenai tingkat kerawanan wilayah berdasarkan karakteristik data kejadian yang dianalisis. 

Hasil pengelompokan tersebut kemudian disajikan melalui Sistem Informasi Geografis berbasis web dalam bentuk peta digital. Sistem menampilkan persebaran lokasi kejadian serta hasil pengelompokan tingkat kerawanan wilayah yang terdiri atas kategori rendah, sedang, dan tinggi. Dengan demikian, sistem informasi dalam penelitian ini berfungsi sebagai media untuk mengelola, mengolah, dan menyajikan informasi spasial mengenai wilayah rawan CURAS di Kota Sorong. 

## **2.3.4** **_Geographic Information System_ (GIS)** 

Sistem Informasi Geografis (SIG) merupakan suatu sistem berbasis komputer 

yang digunakan untuk mengelola, menyimpan, mengolah, menganalisis, dan 

xxxiii 

menyajikan data yang memiliki informasi geografis. SIG mengintegrasikan data spasial yang menunjukkan posisi atau lokasi suatu objek dengan data nonspasial atau data atribut yang menjelaskan karakteristik objek tersebut. Data spasial dapat direpresentasikan dalam bentuk raster maupun vektor, sedangkan data atribut digunakan untuk memberikan informasi deskriptif mengenai objek yang direpresentasikan dalam data spasial. Integrasi antara data spasial dan data atribut memungkinkan SIG menghasilkan informasi geografis yang dapat digunakan untuk memahami dan menganalisis suatu wilayah (Munir, 2021) Dalam SIG, data spasial berbasis vektor dapat direpresentasikan menggunakan tiga bentuk dasar, yaitu titik (point), garis (line), dan poligon (polygon). Titik digunakan untuk menunjukkan lokasi suatu objek, garis digunakan untuk merepresentasikan objek yang memiliki bentuk memanjang, sedangkan poligon digunakan untuk menggambarkan objek yang memiliki batas dan luasan wilayah. Data spasial tersebut dapat dihubungkan dengan data atribut yang disimpan dalam bentuk tabel sehingga karakteristik dari setiap objek dapat ditampilkan bersama informasi lokasinya. Penerapan SIG berbasis web memungkinkan data spasial dan atribut tersebut disajikan dalam bentuk peta digital yang dapat diakses dan digunakan oleh pengguna secara lebih mudah (Rahardi et al., 2022). 

Dalam penelitian ini, Sistem Informasi Geografis digunakan sebagai media untuk memvisualisasikan persebaran kejadian pencurian dengan kekerasan (CURAS) di Kota Sorong. Data spasial berupa titik (point) digunakan untuk merepresentasikan koordinat lokasi kejadian CURAS, sedangkan data atribut digunakan untuk menyimpan informasi wilayah, tahun kejadian, jumlah kasus, serta hasil pengelompokan menggunakan metode K-Means Clustering. Data tersebut 

xxxiv 

kemudian diintegrasikan ke dalam sistem pemetaan berbasis web untuk menghasilkan visualisasi peta digital dengan kategori tingkat kerawanan rendah, sedang, dan tinggi sehingga pengguna dapat melihat persebaran wilayah rawan begal di Kota Sorong. 

## **2.3.5** **_WebGIS_** 

_WebGIS_ ( _Web Geographic Information System_ ) merupakan pengembangan dari Sistem Informasi Geografis (SIG) yang memanfaatkan teknologi web untuk menyajikan, mengelola, dan mengakses informasi geografis melalui jaringan internet. WebGIS memungkinkan informasi spasial disajikan melalui halaman web sehingga pengguna dapat mengakses informasi geografis secara lebih mudah dan interaktif. WebGIS mengintegrasikan beberapa komponen teknologi, seperti basis data, pemrograman web, dan layanan peta digital untuk menampilkan informasi geografis dalam bentuk visual. Penerapan WebGIS juga memungkinkan informasi lokasi beserta atribut objek geografis disajikan melalui peta berbasis web (Tendean et al., 2023). 

Dalam penelitian ini, WebGIS digunakan sebagai media implementasi Sistem Informasi Geografis untuk menampilkan persebaran wilayah rawan begal di Kota Sorong. Data spasial berupa koordinat kejadian CURAS dan data atribut hasil pengolahan K-Means Clustering ditampilkan dalam bentuk peta digital interaktif sehingga pengguna dapat mengetahui klasifikasi tingkat kerawanan wilayah berdasarkan kategori rendah, sedang, dan tinggi. 

## **2.3.6** **_K-Means Clustering_** 

Clustering merupakan salah satu metode dalam data mining yang digunakan untuk mengelompokkan data berdasarkan kesamaan karakteristik tertentu ke dalam 

xxxv 

beberapa kelompok (cluster). Salah satu algoritma yang dapat digunakan dalam proses clustering adalah K-Means Clustering. K-Means mengelompokkan data ke dalam sejumlah cluster berdasarkan kedekatan karakteristik data terhadap pusat kelompok (centroid). Proses pengelompokan dilakukan dengan menentukan jumlah cluster, menentukan centroid awal, menghitung jarak antara setiap data dengan centroid, mengelompokkan data berdasarkan jarak terdekat, kemudian memperbarui nilai centroid secara iteratif hingga diperoleh kondisi konvergen (Uma et al., 2025). Penerapan K-Means juga dapat digunakan untuk melakukan pengelompokan sekaligus mendukung proses pemetaan berdasarkan karakteristik data pada suatu wilayah (Irawan et al., 2025). 

Dalam penelitian ini, algoritma K-Means Clustering digunakan untuk mengelompokkan wilayah di Kota Sorong berdasarkan tingkat kerawanan pencurian dengan kekerasan (CURAS). Data kejadian CURAS yang telah dikumpulkan akan diolah berdasarkan variabel penelitian, kemudian dikelompokkan menggunakan K- Means untuk memperoleh kelompok wilayah dengan tingkat kerawanan rendah, sedang, dan tinggi. Hasil pengelompokan tersebut selanjutnya digunakan sebagai informasi yang ditampilkan pada WebGIS dalam bentuk peta digital sehingga persebaran tingkat kerawanan wilayah di Kota Sorong dapat divisualisasikan secara lebih mudah. 

Penentuan jumlah cluster dalam penelitian ini menggunakan Elbow Method. Metode Elbow digunakan dengan menghitung nilai Sum of Squared Error (SSE) pada beberapa kemungkinan jumlah cluster. Nilai SSE kemudian dibandingkan untuk melihat perubahan penurunan kesalahan pada setiap jumlah cluster. Titik perubahan penurunan SSE yang mulai melandai digunakan sebagai pertimbangan 

xxxvi 

dalam menentukan jumlah cluster yang sesuai. (Uma et al., 2025) menerapkan Elbow Method dengan menghitung SSE pada beberapa nilai K sebelum menentukan jumlah cluster, sedangkan (Irawan et al., 2025) mengintegrasikan Elbow Method dengan K- Means untuk menentukan jumlah cluster dalam proses pemetaan wilayah. 

## **2.3.7 Normalisai Data** 

Normalisasi data merupakan tahap prapemrosesan yang bertujuan untuk menyamakan skala nilai antarvariabel sebelum dilakukan proses pengelompokan menggunakan algoritma K-Means Clustering. Normalisasi diperlukan karena setiap variabel dapat memiliki rentang nilai yang berbeda. Perbedaan skala tersebut dapat memengaruhi perhitungan jarak antarobjek sehingga variabel dengan nilai yang lebih besar berpotensi memberikan pengaruh lebih dominan terhadap hasil pengelompokan(Chantha Wongoutong, 2024). 

Salah satu teknik normalisasi yang dapat digunakan adalah Min-Max Scaling. Teknik ini mengubah nilai data ke dalam rentang tertentu, umumnya antara 0 dan 1. Rumus normalisasi Min-Max adalah sebagai berikut: 



Keterangan: 



2. _X_ = _nilai data asli._ 





Dalam penelitian ini, normalisasi Min-Max digunakan untuk menyamakan skala variabel yang digunakan dalam pengelompokan tingkat kerawanan CURAS 

xxxvii 

per kelurahan di Kota Sorong. Dengan demikian, proses perhitungan jarak pada algoritma K-Means dapat dilakukan pada variabel yang telah memiliki skala sebanding. 

## **2.3.8 Evaluasi Hasil Clustering** 

Evaluasi clustering merupakan proses untuk menilai kualitas hasil pengelompokan berdasarkan tingkat kemiripan objek dalam kelompok yang sama dan perbedaan objek antar kelompok. Evaluasi diperlukan untuk mengetahui sejauh mana kelompok yang terbentuk melalui algoritma K-Means memiliki karakteristik yang cukup kompak dan terpisah. 

Salah satu metode evaluasi yang dapat digunakan adalah Silhouette Coefficient. Metode ini mengukur kesesuaian suatu objek terhadap kelompoknya dibandingkan dengan kelompok lain. Nilai Silhouette berada pada rentang -1 sampai 1. Nilai yang mendekati 1 menunjukkan bahwa objek cenderung sesuai dengan kelompoknya, nilai yang mendekati 0 menunjukkan bahwa objek berada di antara dua kelompok, sedangkan nilai negatif menunjukkan kemungkinan objek lebih dekat dengan kelompok lain (Rousseeuw, 1987). 

Rumus Silhouette Coefficient adalah sebagai berikut: 



Keterangan: 

1. _s_ ( _i_ )=¿ nilai Silhouette untuk objek ke - (i). 

2. _a_ ( _i_ )=¿ rata-rata jarak objek ke - (i) terhadap objek lain dalam kelompok yang sama. 

3. _b_ ( _i_ )=¿ rata-rata jarak terkecil antara objek ke - (i) dan objek-objek dalam 

xxxviii 

kelompok lain, dengan menghitung rata-rata jarak ke masing-masing kelompok lain terlebih dahulu. 

Nilai Silhouette keseluruhan diperoleh dari rata-rata nilai Silhouette seluruh objek yang dianalisis. Dalam penelitian ini, Silhouette Coefficient digunakan untuk mengevaluasi kualitas hasil pengelompokan kelurahan berdasarkan data CURAS menggunakan algoritma K-Means Clustering. Hasil evaluasi menjadi salah satu dasar dalam menilai kualitas pengelompokan, tetapi tidak secara otomatis menentukan bahwa kategori kerawanan yang terbentuk telah benar secara substantif. 

## **2.3.9 Peta Choropleth** 

Peta choropleth merupakan peta tematik yang menyajikan perbedaan nilai atau kategori suatu variabel pada wilayah geografis melalui variasi warna. Setiap wilayah diberi warna berdasarkan atribut tertentu sehingga perbedaan kondisi antarwilayah dapat diamati secara visual. Peta ini dapat digunakan untuk menyajikan data statistik berdasarkan batas administrasi, seperti provinsi, kabupaten, kecamatan, maupun kelurahan (Moser, 2025). 

Dalam penelitian ini, peta choropleth digunakan untuk memvisualisasikan hasil pengelompokan tingkat kerawanan CURAS pada setiap kelurahan di Kota Sorong. Setiap kelurahan ditampilkan dengan warna yang mewakili kategori tingkat kerawanan rendah, sedang, atau tinggi berdasarkan hasil K-Means Clustering. Peta dilengkapi dengan legenda agar pengguna dapat memahami makna setiap warna. 

Penerapan peta choropleth pada WebGIS diharapkan dapat memudahkan masyarakat, pemerintah daerah, dan aparat keamanan dalam memahami distribusi kasus CURAS secara spasial. Warna pada peta menunjukkan hasil pengelompokan 

xxxix 

berdasarkan data yang dianalisis, bukan kepastian terjadinya tindak pidana pada masa mendatang. 

## **2.3.10 Format Data Spasial GeoJSON dan Shapefile** 

Data spasial merupakan data yang menggambarkan lokasi, bentuk, atau batas suatu objek geografis. Dalam Sistem Informasi Geografis, data spasial digunakan untuk merepresentasikan objek pada peta dan menghubungkannya dengan informasi atribut yang berkaitan. 

GeoJSON merupakan format pertukaran data geografis berbasis JSON yang digunakan untuk menyimpan geometri dan atribut objek geografis. Format ini mendukung beberapa jenis geometri, seperti Point, LineString, Polygon, dan MultiPolygon. GeoJSON dapat digunakan untuk merepresentasikan batas administrasi kelurahan dan menampilkan informasi tersebut pada aplikasi WebGIS. 

Shapefile merupakan format data spasial berbasis vektor yang banyak digunakan dalam perangkat lunak Sistem Informasi Geografis. Data Shapefile umumnya terdiri atas beberapa berkas yang saling berkaitan untuk menyimpan geometri, indeks, dan atribut objek geografis (Esri & Paper, 1998). 

Dalam penelitian ini, data spasial batas administrasi kelurahan di Kota Sorong digunakan sebagai dasar dalam menampilkan hasil pengelompokan tingkat kerawanan CURAS pada peta digital. Data batas administrasi dapat menggunakan format GeoJSON atau Shapefile, sesuai dengan format data yang tersedia dan teknologi pemetaan yang diterapkan. Setiap wilayah perlu memiliki identitas yang konsisten agar data spasial dapat dihubungkan dengan hasil pengelompokan K- Means. 

xl 

## **2.3.11 Kriminologi Spasial** 

Kriminologi spasial merupakan pendekatan dalam kajian kejahatan yang memperhatikan hubungan antara kejadian tindak pidana, lokasi geografis, dan pola persebarannya. Pendekatan ini digunakan untuk memahami bagaimana kejadian kejahatan tersebar pada ruang tertentu serta bagaimana karakteristik lokasi dapat berkaitan dengan pola kejahatan (Hipp & Williams, 2020). 

Dalam penelitian ini, kriminologi spasial menjadi landasan konseptual untuk memahami pentingnya analisis persebaran kasus CURAS berdasarkan kelurahan di Kota Sorong. Melalui pemetaan dan pengelompokan data, perbedaan distribusi kasus antarwilayah dapat disajikan dalam bentuk informasi spasial yang lebih mudah dipahami. 

## **1. Crime Hotspot** 

Crime hotspot merupakan lokasi atau area yang menunjukkan konsentrasi kejadian kejahatan relatif tinggi dibandingkan dengan lokasi lain. Konsep ini digunakan dalam kajian kriminologi untuk memahami pola konsentrasi kejahatan secara geografis dan membantu mengidentifikasi wilayah yang perlu mendapat perhatian lebih lanjut (Weisburd et al., 2024). 

Konsep crime hotspot relevan dengan penelitian ini karena penelitian berfokus pada persebaran kasus CURAS antarwilayah di Kota Sorong. Namun, penelitian ini menggunakan algoritma K-Means Clustering untuk mengelompokkan kelurahan berdasarkan variabel kasus yang ditentukan, bukan menerapkan metode analisis hotspot khusus seperti Kernel Density Estimation. Oleh karena itu, konsep crime hotspot digunakan sebagai landasan pendukung untuk memahami pola persebaran kejahatan, bukan sebagai metode utama pengolahan data. 

xli 

## **2. Routine Activity Theory** 

Routine Activity Theory atau teori aktivitas rutin menjelaskan bahwa peluang terjadinya kejahatan berkaitan dengan pertemuan tiga unsur, yaitu pelaku yang termotivasi, target yang sesuai, dan tidak adanya pengawasan atau penjagaan yang memadai. Pertemuan ketiga unsur tersebut dapat terjadi pada tempat dan waktu tertentu sehingga relevan untuk memahami kondisi yang memungkinkan terjadinya tindak kejahatan. 

Dalam penelitian ini, Routine Activity Theory digunakan sebagai landasan konseptual untuk memahami bahwa kejadian CURAS dapat berkaitan dengan aktivitas manusia, karakteristik tempat, dan kondisi pengawasan. Meskipun demikian, penelitian ini berfokus pada pengelompokan data kasus CURAS per kelurahan menggunakan K-Means Clustering. Oleh sebab itu, teori aktivitas rutin tidak digunakan sebagai algoritma pengolahan data dan tidak dianggap telah diuji secara langsung apabila variabel yang mewakili unsur-unsur teori tersebut tidak dikumpulkan. 

## **2.4 Teknologi Pengembangan** 

## **2.4.1 HTML** 

HTML ( _HyperText Markup Language_ ) merupakan bahasa yang digunakan untuk membangun struktur sebuah halaman web. HTML berfungsi menyusun berbagai elemen yang terdapat pada halaman web sehingga dapat ditampilkan oleh browser. Dalam pengembangan web, HTML menjadi salah satu teknologi dasar yang digunakan untuk membentuk struktur halaman, sedangkan CSS digunakan untuk mengatur desain dan tata letak dari elemen yang telah dibuat menggunakan HTML (Mardiansyah et al., 2024). 

xlii 

Penggunaan HTML juga dapat diterapkan dalam pembangunan sistem informasi berbasis web. (Ramdani et al., 2023)  menerapkan PHP-HTML dalam pengembangan website berbasis online yang digunakan untuk mendukung proses penyampaian informasi dan pengolahan data. Hal tersebut menunjukkan bahwa HTML dapat digunakan sebagai bagian dari teknologi pengembangan aplikasi berbasis web yang terintegrasi dengan bahasa pemrograman dan basis data untuk menghasilkan sistem yang dapat diakses melalui jaringan internet (Ramdani et al., 2023). 

Dalam penelitian ini, HTML digunakan untuk membangun struktur antarmuka WebGIS pemetaan wilayah rawan begal di Kota Sorong. Implementasi HTML digunakan dalam penyusunan halaman utama, halaman login admin, dashboard, halaman pengelolaan data kejadian pencurian dengan kekerasan (CURAS), formulir pengolahan data, serta halaman yang menampilkan peta digital. Struktur HTML tersebut menjadi dasar dalam mengintegrasikan komponen antarmuka dengan data dan visualisasi peta sehingga informasi hasil pengelompokan wilayah menggunakan K-Means Clustering dapat disajikan melalui sistem WebGIS berbasis web. 

## **2.4.2 CSS (Cascading Style Sheets)** 

CSS (Cascading Style Sheets) merupakan bahasa yang digunakan untuk mengatur tampilan dan tata letak halaman web yang dibangun menggunakan HTML. CSS berfungsi mengatur berbagai aspek visual halaman web, seperti warna, jenis dan ukuran huruf, serta tata letak elemen. Penggunaan CSS bersama HTML memungkinkan struktur halaman web yang telah dibuat dapat disajikan dengan tampilan yang lebih terorganisasi dan menarik (Mardiansyah et al., 2024). 

xliii 

CSS juga digunakan untuk mengatur tampilan halaman web agar dapat menyesuaikan dengan berbagai perangkat. (Sinlae et al., 2024) menjelaskan bahwa penggunaan CSS mencakup pengaturan tata letak, warna, font, dan gaya tampilan halaman web, termasuk pembuatan tampilan yang responsif agar dapat ditampilkan dengan baik pada berbagai perangkat. Dengan demikian, CSS berperan dalam mendukung penyajian antarmuka web agar lebih terstruktur dan mudah digunakan. 

Dalam penelitian ini, CSS digunakan untuk mengatur tampilan antarmuka sistem WebGIS pemetaan wilayah rawan begal di Kota Sorong. Implementasi CSS mencakup pengaturan tampilan halaman login, dashboard, tabel pengelolaan data CURAS, formulir input data, serta elemen antarmuka pada halaman peta digital. Penggunaan CSS bertujuan untuk menghasilkan tampilan sistem yang terstruktur, responsif, dan mendukung kemudahan pengguna dalam mengakses informasi hasil pemetaan wilayah rawan begal. 

## **2.4.3** **_JavaScript_** 

_JavaScript_ merupakan bahasa pemrograman yang digunakan untuk membuat halaman web menjadi lebih dinamis dan interaktif. Berbeda dengan HTML yang berfungsi menyusun struktur halaman dan CSS yang mengatur tampilan, JavaScript berperan dalam mengatur perilaku elemen web berdasarkan interaksi pengguna. JavaScript termasuk bahasa pemrograman client-side yang proses eksekusinya dilakukan pada sisi pengguna melalui browser, sehingga mampu memberikan respons secara langsung tanpa harus melakukan pemuatan ulang halaman secara keseluruhan .(Fatimah & Sukmawati, 2025) 

Dalam pengembangan aplikasi berbasis web, JavaScript digunakan untuk menangani berbagai fungsi interaktif seperti validasi formulir, manipulasi elemen 

xliv 

halaman, pengelolaan peristiwa (event handling), serta komunikasi antara antarmuka pengguna dengan server menggunakan teknologi seperti AJAX atau pertukaran data berbasis JSON. Kemampuan tersebut menjadikan JavaScript sebagai salah satu komponen penting dalam pembangunan aplikasi web modern, termasuk aplikasi yang membutuhkan penyajian data secara dinamis dan interaktif. 

Pada penelitian ini, JavaScript digunakan untuk mendukung pengembangan sistem WebGIS pemetaan wilayah rawan begal di Kota Sorong. Implementasi JavaScript digunakan dalam pengelolaan interaksi pengguna pada halaman web, pengolahan data koordinat lokasi kejadian pencurian dengan kekerasan (CURAS), serta penghubung antara data dari sisi server dengan visualisasi peta menggunakan Leaflet.js. Dengan penggunaan JavaScript, sistem mampu menampilkan informasi lokasi, marker, dan atribut kejadian secara dinamis sehingga pengguna dapat memahami persebaran wilayah rawan begal melalui peta digital interaktif. 

## **2.4.4** **_Leaftlet_ js** 

Leaflet.js merupakan library JavaScript yang digunakan untuk membangun peta interaktif berbasis web. Penggunaan Leaflet.js dalam pengembangan Sistem Informasi Geografis dapat membantu menampilkan data spasial dalam bentuk peta digital serta meningkatkan interaktivitas dalam penyajian informasi geografis. Leaflet.js juga dapat digunakan sebagai komponen pemetaan dalam aplikasi berbasis web sehingga informasi spasial dapat disajikan secara lebih mudah kepada pengguna (Hartanto et al., 2024). 

Dalam pengembangan WebGIS, Leaflet.js berperan sebagai komponen visualisasi yang menghubungkan data geografis dengan tampilan peta pada halaman web. Penggunaan Leaflet.js memungkinkan objek geografis ditampilkan secara 

xlv 

visual dan interaktif sehingga pengguna dapat melihat persebaran lokasi serta memperoleh informasi yang berkaitan dengan objek yang ditampilkan pada peta (Hartanto et al., 2024). 

Dalam penelitian ini, Leaflet.js digunakan sebagai komponen utama untuk menampilkan hasil pemetaan wilayah rawan begal di Kota Sorong. Data spasial berupa koordinat lokasi kejadian pencurian dengan kekerasan (CURAS) divisualisasikan pada peta digital, sedangkan informasi atribut seperti wilayah, tahun kejadian, jumlah kasus, dan hasil klasifikasi K-Means digunakan sebagai informasi pendukung pada objek peta. Dengan demikian, Leaflet.js digunakan untuk mendukung penyajian hasil pengelompokan wilayah dalam bentuk peta WebGIS yang interaktif. 

## **2.4.5 PHP** 

PHP (Hypertext Preprocessor) merupakan bahasa pemrograman server-side yang digunakan untuk mengembangkan aplikasi web dinamis. PHP dijalankan pada sisi server untuk memproses permintaan pengguna, mengelola logika aplikasi, serta menghasilkan halaman atau data yang akan dikirimkan ke browser. Dalam pengembangan aplikasi berbasis web, PHP dapat diintegrasikan dengan HTML untuk membangun halaman web yang mendukung penyampaian informasi dan pengolahan data secara dinamis (Ramdani et al., 2023). PHP juga dapat digunakan untuk mengelola data melalui integrasi dengan sistem manajemen basis data, seperti MySQL. Integrasi tersebut memungkinkan aplikasi melakukan operasi penambahan, pembacaan, perubahan, dan penghapusan data (Create, Read, Update, Delete atau CRUD). Dengan demikian, PHP berperan dalam menangani proses pengolahan data pada aplikasi berbasis web sesuai dengan kebutuhan sistem. 

xlvi 

Dalam penelitian ini, PHP digunakan sebagai bahasa pemrograman sisi server untuk mengembangkan sistem WebGIS pemetaan wilayah rawan begal di Kota Sorong. PHP berfungsi untuk menangani autentikasi admin, mengelola data kejadian pencurian dengan kekerasan (CURAS), serta melakukan proses penyimpanan dan pengambilan data dari basis data MySQL. Data kejadian dan hasil pengelompokan menggunakan metode K-Means Clustering selanjutnya disediakan untuk ditampilkan pada halaman WebGIS. Proses visualisasi lokasi dan informasi hasil pengelompokan pada peta digital dilakukan menggunakan Leaflet.js sehingga informasi dapat disajikan secara interaktif kepada pengguna. 



<!-- Start of picture text -->
(php)<br><!-- End of picture text -->

**Gambar 2. 2 PHP** 

## **2.5.6 MySQL** 

MySQL merupakan sistem manajemen basis data yang digunakan untuk menyimpan, mengelola, dan mengakses data secara terstruktur. Dalam pengembangan database menggunakan MySQL, struktur data dirancang dengan memperhatikan kebutuhan data, hubungan antarentitas, serta struktur tabel yang akan digunakan. Implementasi tabel pada MySQL dapat mencakup penentuan kolom, tipe data, serta primary key dan foreign key untuk membentuk hubungan antar tabel. MySQL juga dapat digunakan untuk mendukung proses penyimpanan dan pengelolaan data secara efisien dalam suatu sistem informasi (U. K. Siregar et al., 

xlvii 

2024). 

Dalam perancangan basis data, hubungan antar tabel perlu disusun berdasarkan kebutuhan informasi yang akan dikelola. Perancangan tersebut dapat dilakukan menggunakan Entity Relationship Diagram (ERD), Conceptual Data Model (CDM), dan Physical Data Model (PDM) untuk menentukan entitas, atribut, serta relasi yang terdapat dalam basis data. (Mukhlis et al., 2024) menunjukkan bahwa penggunaan CDM, PDM, ERD, dan normalisasi dapat membantu penyusunan tabel relasi yang terstruktur serta mengurangi duplikasi dan ketidaklengkapan data sebelum diterapkan ke dalam MySQL. 

Dalam penelitian ini, MySQL digunakan sebagai basis data utama dalam sistem WebGIS pemetaan wilayah rawan begal di Kota Sorong. MySQL digunakan untuk menyimpan data pengguna, data kejadian pencurian dengan kekerasan (CURAS), data lokasi berupa koordinat geografis, data atribut kejadian, serta data hasil pengelompokan tingkat kerawanan menggunakan metode K-Means Clustering. Data yang tersimpan dalam MySQL selanjutnya diakses melalui PHP untuk mendukung proses pengelolaan dan penyajian informasi pada sistem WebGIS. Hasil pengelompokan dan data lokasi kemudian ditampilkan melalui Leaflet.js dalam bentuk peta digital interaktif. 

## **2.4.7** **_Visual Studio Code_** 

_Visual Studio Code_ merupakan _source code editor_ yang digunakan untuk menulis dan mengelola kode program dalam proses pengembangan aplikasi. Visual Studio Code dapat digunakan sebagai media pengembangan website, termasuk dalam penulisan kode HTML dan pembuatan halaman web. (Firnando et al., 2023) menggunakan Visual Studio Code sebagai salah satu media dalam kegiatan 

xlviii 

pembuatan website dan pembelajaran pemrograman web. Visual Studio Code dapat digunakan untuk mengelola berbagai kode program dalam proses pengembangan aplikasi berbasis web. Penggunaan editor kode membantu pengembang dalam menulis dan mengelola kode sesuai dengan kebutuhan sistem yang dikembangkan. 

Dalam penelitian ini, Visual Studio Code digunakan sebagai source code editor utama dalam proses pembangunan sistem WebGIS pemetaan wilayah rawan begal di Kota Sorong. Visual Studio Code digunakan untuk menulis dan mengelola kode program yang terdiri dari struktur antarmuka menggunakan HTML dan CSS, logika interaksi menggunakan JavaScript dan Leaflet.js, proses pengolahan data menggunakan PHP, serta kode yang berhubungan dengan basis data MySQL. Penggunaan Visual Studio Code mendukung proses pengembangan dan pengelolaan kode program selama pembangunan sistem WebGIS. 

## **2.4.8 Metode Prototype** 

Metode Prototype merupakan salah satu metode pengembangan perangkat lunak yang menggunakan pendekatan iteratif dengan membuat rancangan awal sistem sebagai gambaran dari sistem yang akan dikembangkan. Metode ini memungkinkan pengembang dan pengguna melakukan interaksi secara langsung melalui proses evaluasi terhadap prototype yang dibuat, sehingga kebutuhan sistem dapat dipahami dan disesuaikan secara bertahap. Pendekatan ini membantu mengurangi kesalahan dalam pengembangan karena setiap kekurangan pada rancangan awal dapat diperbaiki melalui proses pengujian dan umpan balik pengguna (Ivan et al., 2024). 

Tahapan dalam metode Prototype umumnya terdiri dari beberapa proses, yaitu analisis kebutuhan, pembuatan rancangan awal (prototype), evaluasi 

xlix 

prototype oleh pengguna, perbaikan sistem, dan implementasi sistem akhir. Pada tahap analisis kebutuhan, pengembang mengidentifikasi kebutuhan pengguna dan fungsi sistem yang akan dibangun. Selanjutnya, prototype dibuat sebagai gambaran awal antarmuka dan alur kerja sistem untuk mendapatkan masukan sebelum dilakukan pengembangan lebih lanjut. 

Dalam penelitian ini, metode Prototype digunakan sebagai pendekatan dalam pengembangan sistem WebGIS pemetaan wilayah rawan begal di Kota Sorong. Metode ini digunakan karena kebutuhan sistem melibatkan proses penyesuaian antara fitur pemetaan, pengelolaan data kejadian CURAS, visualisasi hasil K-Means Clustering, serta kebutuhan pengguna dalam memahami informasi wilayah rawan begal. Melalui metode Prototype, sistem dapat dikembangkan secara bertahap melalui evaluasi dan penyempurnaan hingga menghasilkan aplikasi WebGIS yang sesuai dengan kebutuhan pengguna. 



<!-- Start of picture text -->
Pra,<br>ry<br><!-- End of picture text -->

**Gambar 2. 3 Metode Prototype** 

## **2.4.9** **_Unified Modeling Language_ (UML)** 

_Unified Modeling Language_ (UML) merupakan bahasa pemodelan _visual_ yang digunakan untuk menggambarkan, merancang, dan mendokumentasikan suatu 

l 

sistem. UML menyediakan sejumlah diagram yang dapat digunakan untuk menggambarkan berbagai sudut pandang sistem, baik dari sisi struktur maupun perilaku. Beberapa diagram yang umum digunakan antara lain _Use Case Diagram_ untuk menggambarkan interaksi aktor dengan sistem, _Activity Diagram_ untuk menggambarkan alur aktivitas, dan _Class Diagram_ untuk menggambarkan struktur kelas dalam sistem. Penggunaan UML membantu pengembang menyajikan rancangan sistem dalam bentuk visual sebelum sistem diimplementasikan (Oktarino et al., 2024). 

1. _Use Case Diagram_ 

_Use Case Diagram_ merupakan diagram yang menggambarkan hubungan antara aktor dengan sistem. _Use case_ diagram dapat mendeskripsikan sebuah interaksi antara satu atau lebih aktor dengan sistem yang akan dibuat. _Use case_ diagram dapat digunakan untuk mengetahui fungsi apa saja yang ada di dalam sebuah sistem dan dapat mempresentasikan sebuah interaksi aktor dengan sistem. Simbol - simbol _Use Case Diagram_ dapat dilihat pada Tabel berikut. 

**Tabel 2. 2 Use Case Diagram** 

|**Simbol**<br>~~a~~|**Nama**<br>~~a~~|**Keterangan**|
|---|---|---|
|<br>~~e~~<br>|_Actor_<br> <br>~~]~~<br>|Mewakili peran orang, sistem yang<br>lain, atau alat ketika berkomunikasi<br>dengan_use case._<br>~~o|~~<br>|
|~~o~~<br>|_Use case_<br>~~i ~~<br>|Abstraksi dari interaksi antara sistem<br>dan aktor.<br> ~~i~~<br>|
|~~|~~<br>|_Association_<br><br>|Abstraksi dari penghubung antara<br>aktor dengan_use case._<br>~~fT~~|
|~~ee~~|Generalisasi<br>~~ee~~|Menunjukkan spesialisasi aktor dan<br>dapat berpartisipasi dengan_use case._|



li 

|<<br><include>>|_Include_|Menunjukkan bahwa suatu_use case_<br>seluruhnya merupakan fungsionalitas<br>dari_use case_lainnya.|
|---|---|---|
|||Menunjukkan bahwa suatu_use case_|
|<<br><extend>>|_Extend_|merupakan tambahan fungsional dari<br>_use case_lainnya jika suatu kondisi<br>terpenuhi.|



(Sumber: https://www.researchgate.net/publication/ 

## 2. _Activity Diagram_ 

_Activity diagram_ menunjukkan logika kondisional untuk urutan aktivitas yang diperlukan untuk menyelesaikan suatu proses bisnis. Ini mencakup aktivitas yang dapat bersifat manual atau otomatis. Simbol dan penjelasan _activity diagram_ dapat dilihat pada tabel berikut. 

**Tabel 2. 3 Activity Diagram** 

|**Simbol**|**Nama**|**Keterangan**|
|---|---|---|
||Status awal|Sebuah diagram aktivitas memiliki<br>sebuah status awal|
||Aktivitas|Aktivitas yang dilakukan sistem,<br>aktivitas biasanya diawali dengan kata<br>kerja|
||Percabangan /<br>_Decision_|Percabangan dimana ada pilihan<br>aktivitas yang lebih dari satu|
||Penggabungan /<br>_Join_|Penggabungan yang mana lebih dari<br>satu aktivitas lalu digabungkan jadi<br>satu|
||Status Akhir|Status akhir yang dilakukan sistem,<br>sebuah diagram aktivitas memiliki<br>sebuah status akhir|
|||_Swimlane_<br>memisahkan organisasi|
||_Swimlane_|bisnis yang bertanggung jawab<br>terhadapaktivitasyangterjadi|



lii 

## _3. Flowchart_ 

_Flowchart_ merupakan representasi grafis yang digunakan untuk menggambarkan langkah-langkah dan keputusan dalam suatu proses. Diagram ini menyajikan urutan proses secara sistematis menggunakan simbol-simbol tertentu yang dihubungkan dengan garis atau panah untuk menunjukkan hubungan antarproses. Flowchart dapat digunakan dalam kegiatan analisis, perancangan, dokumentasi, dan pengelolaan suatu proses atau program sehingga alur kerja sistem dapat lebih mudah dipahami secara visual dan terstruktur (Hofifah et al., 2023). 

**Tabel 2. 4 Flowchart** 

|**Simbol**|**Nama**|**Keterangan**|
|---|---|---|
||Flow|Simbol yang digunakan untuk<br>menggabungkan antara simbol yang<br>satu dengan simbol lain.|
||On-Page<br>Reference|Simbol untuk keluar-masuk atau<br>penyambungan proses dalam lembar<br>kerjayangsama.|
||Off-Page<br>Reference|Simbol untuk keluar-masuk atau<br>penyambungan proses dalam lembar<br>kerjayangberbeda.|
||Terminator|Simbol yang menyatakan awal atau<br>akhir suatu program.|
||Process|Simbol yang menyatakan suatu<br>proses yang dilakukan komputer.|
||Decision|Simbol yang menunjukan kondisi<br>tertentu yang akan menghasilkan dua<br>kemungkinan jawaban yaitu ya dan<br>tidak.|
||Input/Output|Simbol yang menyatakan proses<br>input atau output tanpa tergantung<br>peralatan.|



liii 











||Simbol|yang menyatakan suatu|
|---|---|---|
|Manual Operation|proses<br>kompu|yang tidak dilakukan oleh<br>ter.|
|Document|Simbol<br>input<br>bentuk<br>dicetak|yang menyatakan bahwa<br>berasal dari dokumen dalam<br>fisik, atau output yang perlu<br>.|
|Predefine Proses|Simbol<br>bagian|untuk pelaksanaan suatu<br>(sub-program) atau prosedure.|
|Display|Simbol<br>output|yang menyatakan peralatan<br>yang digunakan.|
|Preparation|Simbol<br>tempat<br>pengol<br>awal|yang menyatakan penyediaan<br>penyimpanan<br>suatu<br>ahan untuk memberikan nilai|



(Sumber: _<u>htps://www.dicoding.com/blog/ft</u> lowchart-adalah/_ 

## **2.4.10** **_BlackBox Testing_** 

_Black Box Testing_ merupakan metode pengujian perangkat lunak yang berfokus pada pengujian fungsi sistem berdasarkan masukan ( _input_ ) dan keluaran ( _output_ ) tanpa memeriksa struktur internal kode program. Pengujian dilakukan menggunakan skenario ( _test case_ ) untuk memastikan fungsi sistem berjalan sesuai dengan spesifikasi yang telah ditentukan (Hendartie et al., 2023). 

Dalam penelitian ini, _Black Box Testing_ digunakan untuk menguji fungsi utama WebGIS, meliputi login, pengelolaan data CURAS, proses _K-Means Clustering_ , visualisasi peta, penyajian tingkat kerawanan, dan _logout_ . Setiap fungsi diuji berdasarkan skenario yang telah ditentukan dan dinyatakan berhasil apabila keluaran sistem sesuai dengan hasil yang diharapkan. 

liv 



<!-- Start of picture text -->
Black Box Testing<br>input ——> OC Output<br>Black Box<br><!-- End of picture text -->

**Gambar 2. 4** **_Black Box Testing_** 

## **2.4.11** **_System Usability Scale_ (SUS)** 

_System Usability Scale_ (SUS) merupakan metode yang digunakan untuk mengevaluasi tingkat _usability_ atau kegunaan suatu sistem berdasarkan penilaian dan pengalaman pengguna. SUS menggunakan instrumen berupa 10 pernyataan dengan skala penilaian 1 sampai 5, mulai dari sangat tidak setuju hingga sangat setuju. Pernyataan bernomor ganjil bersifat positif, sedangkan pernyataan bernomor genap bersifat negatif (Sukma et al., 2023). 

Perhitungan skor SUS dilakukan dengan ketentuan bahwa skor pernyataan ganjil dihitung dengan mengurangi nilai jawaban responden dengan 1, sedangkan skor pernyataan genap dihitung dengan mengurangi nilai jawaban responden dari 5. Seluruh skor hasil penyesuaian kemudian dijumlahkan dan dikalikan dengan 2,5 sehingga diperoleh skor SUS setiap responden pada rentang 0 sampai 100 (Brooke, 1996). 

Rumus perhitungan skor SUS untuk setiap responden adalah sebagai berikut: 

## **1. Rumus skor SUS setiap responden** 



Rumus ini benar, dengan ketentuan : 

lv 

- Pernyataan ganjil (1, 3, 5, 7, 9) : _c j_ = _x j_ -1 

- Pernyataan genap (2, 4, 6, 8, 10) : _c j_ =5- _x j_ 

Hasil penyesuaian setiap jawaban dijumlahkan, kemudian dikalikan 2,5. Skor setiap responden berada pada rentang 0–100. 

## **2. Rumus skor rata-rata seluruh responden** 



Rumus ini juga benar. Fungsinya menghitung rata-rata skor SUS dari seluruh responden yang mengisi kuesioner. 

**Tabel 2. 5 SUS** 

|Skor SUS|Grade|Acceptability Range|
|---|---|---|
|0–49|F|Not Acceptable|
|50–59|F|Marginal|
|60–69|D|Marginal|
|70–79|C|Acceptable|
|80–89|B|Acceptable|
|90–100|A|Acceptable|



lvi 

## **BAB III** 

## **METODOLOGI PENELITIAN** 

## **3.1 Lokasi dan Waktu Penelitian** 

## **3.1.1 Lokasi Penelitian** 

Penelitian ini dilaksanakan di Kota Sorong, Provinsi Papua Barat Daya, dengan fokus pada pemetaan wilayah rawan pencurian dengan kekerasan (CURAS) yang dikategorikan sebagai tindak pidana begal. Pemilihan Kota Sorong sebagai lokasi penelitian didasarkan pada kebutuhan pengembangan sistem informasi geografis berbasis web yang mampu mengintegrasikan data spasial dan data atribut kejadian CURAS dalam satu sistem. Data penelitian diperoleh dari Polresta Sorong Kota berupa data kejadian CURAS yang mencakup lokasi kejadian, tahun kejadian, 

dan jumlah kasus. 



**Gambar 3. 1 Lokasi Penelitian** 

## **3.1.2 Waktu Penelitian** 

Estimasi waktu pengerjaan skripsi dan penelitian dilakukan dalam kurun waktu 6 bulan, waktu yang ditempuh selama penelitian dapat dilihat pada tabel di bawah ini. 

lvii 

**Tabel 3. 1 Kegiatan Penelitian** 

|Kegiatan|||(Tahu<br>|n 2026) Bulan<br>|||
|---|---|---|---|---|---|---|
||Juni|Juli|Agustus|September|Oktober|November|
|Pengajuan judul|||||||
|Studi literatur|||||||
|Penyusunan<br>proposal|||||||
|Seminar<br>proposal|||||||
|Penelitian|||||||
|Analisis<br>kebutuhan|||||||
|Perancangan<br>Sistem|||||||
|Pembangunan<br>Prototype|||||||
|Pengujian sistem|||||||
|Penyusunan<br>Laporan|||||||
|Seminar Hasil|||||||



lviii 

## **3.2 Tahapan Penelitian** 

## **3.2.1 Alur Penelitian** 



<!-- Start of picture text -->
INDENTIFIKASI MASALAH<br>PENGUMPULAN DATA<br>(Studi Literatur, Observasi<br>‘Wawancara, Dokumentasi)<br>ANALISIS DATA<br>Data Curas - Data Penduduk - Data Spasial<br>Praporecessing Data<br>Pembersinan data; Validasi lokasi; argegasi per kelurahan;<br>‘pembetukan variabel; normalsasijika di periuhkan<br>Peneniuan Jumiah Custer (EIboW)<br>Analisis WSS; Evaluasi Phan K= 3<br>KeMeans Clustering<br>Inisalisasi centroid: rtung jarak; bentuk Custer, perbarui<br>hingga konvergen<br>Evaluasl Custer<br>(Sthouette Costicient)<br>Kategon Kerawanan<br>Rendah, Sedang, Tinggi<br>PENGEMBANGAN SISTEM - METODE PROTOTYPE<br>Communication Modeling Construction Development<br>{analisis Kebutunan) >) Quick Plan >) ouick Design [>] of Prototype Delivery& Feedback<br>PENGUJIAN DAN VALIDAS! SISTEM<br>der Ten ‘Sistem Usabiiy Scale |_| Validasi Kualtat Oren<br>Kesimpulan & saran<br><!-- End of picture text -->

**Gambar 3. 2 Alur Penelitian** 

## **3.2.2 Identifikasi Masalah** 

Tahap pertama dalam penelitian ini adalah melakukan identifikasi terhadap 

permasalahan terkait tindak kriminal pencurian dengan kekerasan (CURAS) atau yang dalam masyarakat sering dikaitkan dengan istilah begal di Kota Sorong. 

lix 

Identifikasi masalah dilakukan untuk mengetahui kondisi penyebaran kasus CURAS serta kendala dalam penyajian informasi mengenai wilayah yang memiliki tingkat kerawanan berbeda. Berdasarkan kondisi yang ada, data kasus CURAS masih berupa data pencatatan kejadian yang belum diolah secara optimal untuk mengidentifikasi tingkat kerawanan pada setiap wilayah di Kota Sorong. Informasi mengenai lokasi kejadian belum dikelompokkan secara sistematis berdasarkan tingkat kerawanan, sehingga sulit untuk mengetahui wilayah mana yang termasuk kategori rendah, sedang, maupun tinggi. 

Selain itu, belum tersedianya sistem informasi geografis berbasis web yang mampu mengintegrasikan data lokasi kejadian dengan hasil analisis clustering menyebabkan informasi persebaran wilayah rawan begal belum dapat divisualisasikan secara interaktif dan mudah diakses. Oleh karena itu, diperlukan penerapan metode K-Means Clustering untuk mengelompokkan wilayah berdasarkan karakteristik data CURAS, kemudian hasil pengelompokan tersebut diintegrasikan ke dalam Sistem Informasi Geografis berbasis web untuk menampilkan peta wilayah rawan begal di Kota Sorong. 

## **3.2.3 Pengumpulan Data** 

Data yang dibutuhkan dalam penelitian ini terdiri atas data kasus pencurian dengan kekerasan (CURAS) dan data spasial batas administrasi kelurahan di Kota Sorong. Data kasus CURAS diperoleh dari Polresta Sorong Kota sebagai data utama dalam analisis pengelompokan tingkat kerawanan wilayah. Periode data yang digunakan mencakup tahun 2023, 2024, 2025, dan tahun 2026 sampai dengan tanggal batas data yang ditetapkan berdasarkan ketersediaan data dari Polresta Sorong Kota. Data kejadian tersebut digunakan untuk memperoleh jumlah kasus CURAS pada 

lx 

setiap kelurahan untuk masing-masing tahun pengamatan. 

Data spasial yang dibutuhkan berupa batas administrasi kelurahan di Kota Sorong yang bersumber dari data resmi instansi terkait. Data tersebut digunakan untuk membentuk poligon wilayah pada peta WebGIS. Selanjutnya, data spasial diintegrasikan dengan hasil pengelompokan menggunakan algoritma K-Means Clustering sehingga tingkat kerawanan CURAS dapat divisualisasikan berdasarkan unit analisis berupa kelurahan. 

Pengumpulan data dilakukan melalui beberapa teknik, yaitu studi literatur, observasi, wawancara, dan dokumentasi, dengan uraian sebagai berikut. 

## 1. Studi Literatur 

Studi literatur dilakukan dengan mempelajari buku, jurnal ilmiah, artikel ilmiah, dan penelitian terdahulu yang berkaitan dengan Sistem Informasi Geografis (SIG), WebGIS, algoritma K-Means Clustering, pemetaan kriminalitas, serta metode pengembangan sistem Prototype. Studi literatur bertujuan memperoleh landasan teori dan referensi ilmiah yang mendukung penentuan metode analisis, perancangan sistem, dan pelaksanaan penelitian. 

## 2. Observasi 

Observasi dilakukan untuk mengamati kondisi wilayah penelitian serta mengidentifikasi kebutuhan informasi yang berkaitan dengan pemetaan tingkat kerawanan CURAS di Kota Sorong. Observasi juga digunakan untuk memahami konteks wilayah penelitian dan mendukung identifikasi kebutuhan sistem WebGIS yang akan dikembangkan. 

## 3. Wawancara 

Wawancara dilakukan dengan pihak terkait, khususnya pihak Polresta Sorong 

lxi 

Kota, untuk memperoleh informasi mengenai data kejadian CURAS, pencatatan lokasi kejadian, ketersediaan data berdasarkan periode penelitian, serta kebutuhan informasi dalam pemetaan wilayah rawan CURAS. Informasi yang diperoleh digunakan untuk memperjelas kebutuhan data penelitian dan kebutuhan sistem yang akan dikembangkan. 

## 4. Dokumentasi 

Dokumentasi dilakukan dengan mengumpulkan dokumen dan data yang relevan dengan penelitian, meliputi data kejadian CURAS dari Polresta Sorong Kota serta data batas administrasi kelurahan dari sumber resmi yang dapat dipertanggungjawabkan. Data tersebut selanjutnya diperiksa dan disiapkan untuk tahap preprocessing, pembentukan variabel penelitian, analisis K-Means Clustering, serta visualisasi hasil pengelompokan pada WebGIS. 

## **3.2.4 Analisis Data** 

Tahap analisis data dilakukan untuk mengolah data pencurian dengan kekerasan (CURAS) yang diperoleh dari Polresta Sorong Kota. Data kejadian direkap berdasarkan kelurahan di Kota Sorong sehingga setiap kelurahan menjadi satu objek analisis. Unit analisis dalam penelitian ini adalah seluruh wilayah <u>administrasi kelurahan di Kota Sorong yang berjumlah 41 kelurahan yang tersebar di 10 distrik. Setiap kelurahan membentuk satu unit observasi (i = 1, 2, …, 41) yang atribut numeriknya dipetakan ke dalam matriks data berdimensi 41 x 4, yaitu 41 kelurahan (N = 41) dan 4 variabel (m = 4), sebelum dilakukan normalisasi Min-Max dan pengelompokan menggunakan algoritma K-Means. Variabel yang digunakan dalam pengelompokan terdiri atas jumlah kasus CURAS tahun 2023, 2024, dan 2025, serta jumlah kasus CURAS tahun 2026 berjalan yang telah dikonversi ke dasar satu</u> 

lxii 

<u>tahun penuh (annualisasi) agar sebanding dengan tahun-tahun sebelumnya.</u> 

Tahapan analisis data meliputi pemeriksaan dan preprocessing data, pembentukan variabel, penentuan jumlah cluster menggunakan metode Elbow, pengelompokan menggunakan algoritma K-Means Clustering dengan jumlah tiga cluster (K=3), evaluasi kualitas pengelompokan menggunakan Silhouette Coefficient, serta interpretasi hasil cluster. Jumlah cluster sebanyak tiga digunakan untuk mendukung pengelompokan tingkat kerawanan ke dalam kategori rendah, sedang, dan tinggi. Hasil pengelompokan selanjutnya diintegrasikan dengan data spasial batas administrasi kelurahan untuk divisualisasikan pada Sistem Informasi Geografis berbasis web (WebGIS). 

1. Data Curas 

Data CURAS merupakan data utama yang digunakan dalam proses analisis. Data tersebut diperoleh dari Polresta Sorong Kota dengan periode pengamatan tahun 2023, 2024, 2025, dan tahun 2026 sampai dengan tanggal batas data yang diterima. Informasi yang digunakan mencakup waktu kejadian, jalan, kelurahan, dan alamat kejadian sesuai dengan ketersediaan data dari pihak kepolisian. 

Sebelum digunakan dalam proses pengelompokan, data diperiksa untuk mengetahui kelengkapan informasi, kesesuaian periode, kemungkinan duplikasi, dan kejelasan lokasi kejadian. Selanjutnya, data direkap berdasarkan kelurahan dan tahun kejadian sehingga diperoleh jumlah kasus CURAS untuk setiap kelurahan pada masing-masing tahun pengamatan. Hasil rekapitulasi tersebut digunakan sebagai masukan dalam algoritma K-Means Clustering. 

2. Data Penduduk 

Data penduduk digunakan sebagai informasi pendukung untuk memberikan 

lxiii 

gambaran mengenai kondisi kependudukan di Kota Sorong. Data diperoleh dari publikasi atau sumber resmi Badan Pusat Statistik (BPS) yang relevan dengan wilayah dan periode penelitian. 

Dalam penelitian ini, data penduduk tidak digunakan sebagai variabel masukan dalam algoritma K-Means Clustering. Pengelompokan dilakukan berdasarkan empat variabel jumlah kasus CURAS tahunan yang telah ditentukan. Oleh karena itu, data penduduk hanya digunakan sebagai informasi kontekstual dan tidak memengaruhi perhitungan jarak maupun pembentukan cluster. 

3. Data Spasial 

Data spasial yang digunakan berupa batas administrasi kelurahan di Kota Sorong dalam format yang dapat diolah secara digital, seperti shapefile atau GeoJSON. Data tersebut diperoleh dari sumber resmi yang sesuai dengan wilayah penelitian dan diperiksa untuk memastikan kelengkapan serta kesesuaian nama atau identitas kelurahan. 

Data spasial digunakan untuk menghubungkan hasil pengelompokan K- Means dengan wilayah administrasi kelurahan. Penggabungan dilakukan berdasarkan identitas wilayah yang sesuai sehingga setiap poligon kelurahan dapat menampilkan kategori tingkat kerawanan berdasarkan hasil analisis. Data spasial berfungsi sebagai dasar visualisasi pada WebGIS dan tidak digunakan sebagai variabel masukan dalam proses K-Means Clustering. 

4. Preprocessing Data 

Preprocessing merupakan tahap persiapan data sebelum proses pengelompokan menggunakan algoritma K-Means Clustering. Tahap ini bertujuan memastikan data memiliki kelengkapan, format, dan struktur yang sesuai dengan 

lxiv 

kebutuhan analisis. Proses preprocessing meliputi beberapa tahapan berikut. 

- a. Pembersihan data, yaitu memeriksa kelengkapan data, kesesuaian format, kemungkinan duplikasi, dan ketidaksesuaian informasi. Data yang tidak lengkap atau meragukan diperiksa lebih lanjut sebelum digunakan dalam analisis. 

- b. Validasi lokasi kejadian, yaitu memeriksa informasi jalan, alamat, dan kelurahan untuk memastikan setiap kejadian dapat dikaitkan dengan kelurahan yang sesuai. Apabila lokasi belum jelas, dilakukan pemeriksaan berdasarkan informasi yang tersedia. Geocoding dilakukan apabila koordinat diperlukan untuk membantu validasi lokasi dan belum tersedia dalam data. 

- c. Agregasi data per kelurahan, yaitu mengelompokkan kejadian berdasarkan kelurahan tempat kejadian dan tahun pengamatan. Hasil tahap ini berupa jumlah kasus CURAS pada setiap kelurahan untuk masing-masing tahun. 

- d. <u>Penyetaraan periode data tahun 2026 (annualisasi), yaitu mengonversi jumlah kasus tahun 2026 yang baru mencakup b bulan ke dasar 12 bulan menggunakan Persamaan (3.1) agar nilainya sebanding dengan jumlah kasus tahun penuh 2023, 2024, dan 2025. Langkah ini diperlukan karena data yang belum genap satu tahun, apabila dimasukkan apa adanya, akan menimbulkan bias pada perhitungan jarak Euclidean.</u> 

- e. Pembentukan variabel, yaitu menyusun hasil agregasi ke dalam tabel numerik dengan empat variabel masukan, yaitu jumlah kasus CURAS tahun 2023, 2024, 2025, dan 2026 (X4 berupa nilai hasil annualisasi), sehingga diperoleh matriks <u>data berdimensi 41 x 4 (41 kelurahan dan 4 variabel).</u> 

- f. Normalisasi data merupakan tahap untuk menyamakan skala nilai antarvariabel 

lxv 

sebelum dilakukan perhitungan jarak menggunakan algoritma K-Means Clustering. Dalam penelitian ini, normalisasi direncanakan menggunakan metode Min-Max Scaling, yang mengubah nilai setiap variabel ke dalam rentang 0 sampai 1. Normalisasi dilakukan agar perbedaan rentang nilai antarvariabel tidak secara langsung mendominasi perhitungan jarak dalam proses pengelompokan. 

Normalisasi dilakukan terhadap empat variabel masukan, yaitu jumlah kasus CURAS tahun 2023, 2024, 2025, dan 2026. Hasil normalisasi selanjutnya digunakan dalam proses perhitungan jarak Euclidean dan pembentukan cluster menggunakan algoritma K-Means Clustering. Data jumlah kasus dalam skala aslinya tetap digunakan sebagai acuan untuk membantu interpretasi karakteristik setiap cluster. Hasil preprocessing berupa dataset numerik yang terdiri atas satu baris untuk setiap kelurahan dan empat variabel jumlah kasus tahunan. Dataset tersebut selanjutnya digunakan dalam proses penentuan jumlah cluster dan pengelompokan menggunakan algoritma K-Means Clustering. 

## 5. Penentuan Variabel 

Variabel masukan ditentukan berdasarkan jumlah kasus CURAS pada setiap kelurahan di Kota Sorong selama periode pengamatan tahun 2023–2026. Data diperoleh dari Polresta Sorong Kota dan direkap berdasarkan kelurahan tempat kejadian. Variabel yang digunakan dalam proses pengelompokan disajikan pada Tabel 3.2 

**Tabel 3. 2 Variabel** 

|Kode|Variabel<br>Definisi|Operasional|Sumber Data|Satuan|
|---|---|---|---|---|
|X1|Jumlah<br>Total kasus|CURAS pada|Polresta|Kasus|



lxvi 

||Kasus<br>CURAS<br>tahun 2023|setiap<br>tahun|kelurahan selama<br>2023|Sorong Kota||
|---|---|---|---|---|---|
|X2|Jumlah<br>Kasus<br>CURAS<br>tahun 2024|Total<br>setiap<br>tahun|kasus CURAS pada<br>kelurahan selama<br>2024|Polresta<br>Sorong Kota|Kasus|
|X3|Jumlah<br>Kasus<br>CURAS<br>tahun 2025|Total<br>setiap<br>tahun|kasus CURAS pada<br>kelurahan selama<br>2025|Polresta<br>Sorong Kota|Kasus|
|X4|Jumlah<br>Kasus<br>CURAS<br>tahun 2026<br>(annualisasi)|Jumla<br>setiap<br>yang<br>satu<br>mengg<br>(3.1),<br>jumlah<br>tercata|h kasus CURAS pada<br>kelurahan tahun 2026<br>dikonversi ke dasar<br>tahun<br>penuh<br>unakan Persamaan<br>dengan b adalah<br>bulan data 2026 yang<br>t|Polresta<br>Sorong Kota|Kasus/<br>Tahun|



Keempat variabel tersebut digunakan untuk menggambarkan pola jumlah kasus CURAS pada setiap kelurahan berdasarkan tahun pengamatan. Data tahun <u>2026 merupakan data periode berjalan yang belum mencakup satu tahun penuh. Apabila nilainya dimasukkan apa adanya sebagai variabel yang sejajar dengan tahun 2023 sampai 2025, nilai X4 cenderung lebih kecil secara sistematis sehingga menimbulkan bias pada perhitungan jarak Euclidean. Oleh karena itu, jumlah kasus tahun 2026 dikonversi ke dasar satu tahun penuh (annualisasi) menggunakan Persamaan (3.1) sebelum digunakan sebagai variabel X4. Keempat variabel tersebut</u> menjadi dasar pembentukan cluster menggunakan algoritma K-Means Clustering. 



<u>dengan X4 adalah jumlah kasus CURAS tahun 2026 setelah annualisasi, K2026 adalah jumlah kasus CURAS tahun 2026 yang tercatat sampai batas data, dan b adalah jumlah bulan data tahun 2026 yang telah tercatat (1 ≤ b ≤ 12). Annualisasi mengasumsikan kejadian CURAS tersebar merata sepanjang tahun sehingga</u> 

lxvii 

<u>hasilnya merupakan nilai penyetaraan, bukan prediksi; asumsi ini dicatat sebagai keterbatasan penelitian. Nilai X1, X2, dan X3 tetap menggunakan data aktual tahun penuh.</u> 

6. Penentuan Jumlah Cluster dengan Metode Elbow 

Metode Elbow digunakan untuk mengevaluasi pilihan jumlah cluster dengan mengamati perubahan nilai Within-Cluster Sum of Squares (WCSS) pada beberapa alternatif jumlah cluster. WCSS merupakan jumlah kuadrat jarak antara setiap data dan centroid cluster tempat data tersebut berada. Nilai WCSS digunakan untuk mengukur kekompakan data dalam cluster. Semakin kecil nilai WCSS, semakin dekat data terhadap centroid cluster masing-masing. 



Keterangan : 

1. _wcss_ = jumlah kuadrat jarak data terhadap centroid cluster masing-masing. 

2. _k_ = jumlah cluster yang diuji. 

3. _C j_ =¿ kumpulan data yang termasuk dalam cluster ke - (j). 

4. _xi_ =¿ data ke - (i). 

5. _μ j_ =¿ centroid cluster ke - (j). 

6. _∥ xi_ - _μ j ∥_ 2 = kuadrat jarak Euclidean antara data ke - (i) dan centroid cluster ke - (j). 

Dalam penelitian ini, nilai WCSS dihitung untuk beberapa alternatif jumlah cluster, yaitu (K=1) hingga (K=6). Nilai tersebut kemudian divisualisasikan dalam bentuk grafik Elbow untuk mengamati pola penurunan WCSS dan perubahan tingkat kekompakan cluster pada setiap alternatif jumlah cluster. Titik siku pada grafik 

lxviii 

menjadi salah satu pertimbangan dalam mengevaluasi jumlah cluster yang digunakan. 

Jumlah cluster dalam penelitian ini ditetapkan sebanyak tiga ((K=3)) sesuai dengan tujuan penelitian untuk mengelompokkan tingkat kerawanan CURAS per kelurahan di Kota Sorong ke dalam kategori rendah, sedang, dan tinggi. Oleh karena itu, hasil analisis Elbow digunakan untuk mengevaluasi kesesuaian penggunaan tiga cluster terhadap pola data yang dianalisis. 

7. K-Means Clustering 

Setelah tahap preprocessing dan penentuan jumlah cluster dilakukan, tahap selanjutnya adalah pengelompokan data menggunakan algoritma K-Means Clustering. Dalam penelitian ini, K-Means digunakan untuk mengelompokkan kelurahan di Kota Sorong berdasarkan jumlah kasus pencurian dengan kekerasan (CURAS) pada tahun 2023, 2024, 2025, dan 2026 sampai dengan tanggal batas data yang diterima. Jumlah cluster yang digunakan adalah tiga K=3 sesuai dengan tujuan penelitian untuk mengelompokkan tingkat kerawanan CURAS ke dalam kategori rendah, sedang, dan tinggi. 

Proses pengelompokan menggunakan algoritma K-Means Clustering terdiri atas beberapa tahapan sebagai berikut. 

- a. Inisialisasi Centroid Awal 

Pada penelitian ini, penentuan centroid awal dalam algoritma K- Means Clustering menggunakan metode K-Means++. K-Means++ merupakan metode inisialisasi centroid yang dirancang untuk memilih titik pusat awal dengan mempertimbangkan jarak antarobjek data. Pemilihan centroid awal dilakukan sebelum proses iterasi K-Means dimulai. Metode ini 

lxix 

memberikan peluang lebih besar kepada objek yang memiliki jarak lebih jauh dari centroid terdekat untuk dipilih sebagai centroid berikutnya, sehingga centroid awal cenderung tersebar dengan lebih baik. 

<u>Secara matematis, K-Means++ dilakukan dengan langkah berikut. (1) Satu objek dipilih secara acak sebagai centroid pertama (μ1), dengan random seed yang ditetapkan tetap dan dicatat (misalnya seed</u> = <u>42) agar hasil pengelompokan dapat direproduksi. (2) Untuk setiap objek x dihitung D(x), yaitu jarak Euclidean ke centroid terdekat yang telah terpilih. (3) Centroid berikutnya dipilih dari objek yang belum menjadi centroid dengan peluang P(x) yang proporsional terhadap kuadrat jaraknya, sebagaimana Persamaan (3.3). (4) Langkah (2) dan (3) diulang sampai terkumpul K = 3 centroid awal. Seluruh perhitungan dilakukan pada data yang telah dinormalisasi Min-Max.</u> 



<u>dengan P(x) adalah peluang objek x dipilih sebagai centroid berikutnya, D(x) adalah jarak Euclidean objek x ke centroid terdekat yang telah terpilih, dan X adalah himpunan seluruh objek data. Objek yang telah menjadi centroid memiliki D(x) = 0 sehingga tidak dapat terpilih kembali. Contoh perhitungan ditunjukkan pada simulasi satu iterasi pada bagian f.</u> 

Setelah tiga centroid awal diperoleh sesuai dengan jumlah cluster 

yang ditetapkan ((K=3)), proses K-Means dilanjutkan melalui perhitungan jarak Euclidean, penempatan setiap kelurahan ke cluster dengan jarak 

lxx 

terdekat, dan pembaruan centroid berdasarkan nilai rata-rata anggota cluster. 

Proses tersebut diulangi hingga memenuhi kriteria penghentian. Hasil akhirnya berupa pengelompokan kelurahan berdasarkan karakteristik jumlah kasus CURAS tahun 2023, 2024, 2025, dan 2026 sesuai periode data yang digunakan. 

- b. Perhitungan Jarak Euclidean 

Setelah centroid awal ditentukan, jarak antara setiap data kelurahan dan masing-masing centroid dihitung menggunakan Euclidean Distance. Perhitungan dilakukan berdasarkan empat variabel masukan, yaitu jumlah kasus CURAS tahun 2023, 2024, 2025, dan 2026. Apabila normalisasi MinMax diterapkan, perhitungan jarak menggunakan nilai variabel yang telah dinormalisasi. 



1. _d_<sup>(</sup> _x i, μ j_ )= jarak antara data kelurahan ke-\(i\) dan centroid cluster ke-\(j\). 

2. _xik_ =¿ nilai variabel ke-\(k\) pada data kelurahan ke-\(i\). 

3. _μ jk_ = nilai variabel ke-\(k\) pada centroid cluster ke-\(j\). 

4. _m_ = jumlah variabel yang digunakan, yaitu empat variabel. 

5. _i_ = indeks data kelurahan. 

6. _j_ = indeks cluster. 

- c. Penempatan Data ke Dalam Cluster 

Setelah jarak setiap data terhadap seluruh centroid dihitung, setiap 

lxxi 

kelurahan ditempatkan ke dalam cluster dengan jarak Euclidean terkecil. Dengan demikian, setiap kelurahan menjadi anggota salah satu dari tiga cluster berdasarkan kedekatan karakteristik jumlah kasus CURAS terhadap centroid masing-masing. 

- d. Pembaruan Centroid 

Setelah seluruh data ditempatkan ke dalam cluster, centroid baru dihitung berdasarkan rata-rata nilai setiap variabel dari seluruh data yang menjadi anggota cluster tersebut. 



Keterangan : 

   1. _μ j_ =¿ centroid baru pada cluster ke - (j). 

   2. _n j_ =¿ jumlah data yang menjadi anggota cluster ke - (j). 

   3. _C j_ =¿ kumpulan data yang termasuk dalam cluster ke - (j). 

   4. _xi_ =¿ - data yang menjadi anggota cluster ke - (j). 

- e. Iterasi hingga Konvergen 

Tahap perhitungan jarak, penempatan data ke dalam cluster, dan pembaruan centroid dilakukan secara berulang. Pada setiap iterasi, algoritma memeriksa perubahan keanggotaan cluster dan posisi centroid. Proses dihentikan ketika kondisi konvergensi tercapai atau ketika batas maksimum iterasi yang ditetapkan dalam implementasi telah terpenuhi. 

Hasil tahap ini berupa pengelompokan setiap kelurahan ke dalam salah satu dari tiga cluster. Nomor cluster yang dihasilkan belum secara 

lxxii 

langsung menunjukkan kategori rendah, sedang, atau tinggi sehingga diperlukan tahap interpretasi hasil pengelompokan. 

<u>f. Simulasi Perhitungan Manual Satu Iterasi K-Means Clustering</u> 

<u>Untuk memperlihatkan mekanisme perhitungan secara numerik, berikut disajikan simulasi manual satu iterasi K-Means Clustering dengan jumlah cluster K</u> = <u>3. Simulasi menggunakan lima kelurahan sampel (Kelurahan A sampai E) berupa data ilustrasi (dummy) yang hanya bertujuan memperlihatkan alur perhitungan dan bukan merupakan data hasil penelitian. Pada penelitian sebenarnya, perhitungan dilakukan terhadap 41 kelurahan dengan tahapan yang sama. Seluruh perhitungan menggunakan pembulatan empat angka di belakang koma.</u> 

<u>Langkah 1: menampilkan data sampel. Nilai awal variabel X1 sampai X4 pada lima kelurahan sampel disajikan pada Tabel 3.3. Nilai X4 merupakan hasil annualisasi berdasarkan Persamaan (3.1); misalnya, Kelurahan A tercatat memiliki 3 kasus pada 10 bulan data tahun 2026</u> 

<u>sehingga X4 = (3 ÷ 10) x 12 = 3,6.</u> 

**Tabel 3. 3 Data sampel simulasi (nilai awal)** 

|Kelurahan|X1|X2|X3|X4|
|---|---|---|---|---|
|Kelurahan A|4|3|3|3,6|
|Kelurahan B|3|3|2|2,4|
|Kelurahan C|1|1|1|1,2|
|Kelurahan D|0|1|0|0,0|
|Kelurahan E|2|2|1|2,4|



lxxiii 

<u>Langkah 2: normalisasi Min-Max. Setiap nilai dinormalisasi menggunakan Persamaan (2.1). Nilai minimum dan maksimum masingmasing variabel pada data sampel adalah X1 (0 dan 4), X2 (1 dan 3), X3 (0 dan 3), serta X4 (0 dan 3,6). Sebagai contoh, nilai X1 Kelurahan B menjadi (3 − 0) ÷ (4 − 0) = 0,7500 dan nilai X3 Kelurahan B menjadi (2 − 0) ÷ (3 − 0) = 0,6667. Hasil normalisasi seluruh sampel disajikan pada Tabel 3.4.</u> 

**Tabel 3. 4 Hasil normalisasi Min-Max data sampel** 

|Kelurahan|X1|X2|X3|X4|
|---|---|---|---|---|
|Kelurahan A|1,0000|1,0000|1,0000|1,0000|
|Kelurahan B|0,7500|1,0000|0,6667|0,6667|
|Kelurahan C|0,2500|0,0000|0,3333|0,3333|
|Kelurahan D|0,0000|0,0000|0,0000|0,0000|
|Kelurahan E|0,5000|0,5000|0,3333|0,6667|



lxxiv 

<u>Langkah 3: penetapan centroid awal dengan K-Means++ (K = 3). Centroid pertama dipilih secara acak berdasarkan random seed dan dalam simulasi ini jatuh pada Kelurahan C sehingga μ1 = (0,2500; 0,0000; 0,3333; 0,3333). Selanjutnya dihitung D(x)2 terhadap μ1 untuk setiap kelurahan, kemudian peluang P(x) dihitung menggunakan Persamaan (3.3) seperti pada Tabel 3.5. Sebagai contoh, D(A)2 = (1,0000 − 0,2500)2 + (1,0000 − 0,0000)2 + (1,0000 − 0,3333)2 + (1,0000 − 0,3333)2 = 2,4515 dan P(A) = 2,4515 ÷ 4,6321 = 0,5292. Pada simulasi ini centroid kedua diambil dari objek dengan peluang tertinggi, yaitu Kelurahan A (μ2); dalam implementasi, pemilihan dilakukan secara acak berbobot sesuai nilai P(x). Perhitungan kemudian diulang dengan D(x)2 terhadap centroid terdekat dari {μ1, μ2}, dan peluang tertinggi diperoleh pada Kelurahan E sehingga Kelurahan E dipilih sebagai centroid ketiga (μ3). Ketiga centroid awal disajikan pada Tabel 3.6.</u> 

**Tabel 3. 5 Perhitungan peluang pemilihan centroid K-Means++** 

|Kelurahan|D(x)<sup>2</sup>|P(x)|D(x)<sup>2</sup>terhadap|P(x)|
|---|---|---|---|---|
||terhadap_μ_1||centroid terdekat<br>dari{_μ_1_, μ_2}||
|Kelurahan A|2,4515|0,5292|0,0000|0,0000|
|Kelurahan B|1,4723|0,3178|0,2847|0,2867|
|Kelurahan C|0,0000|0,0000|0,0000|0,0000|
|Kelurahan D|0,2847|0,0615|0,2847|0,2867|
|Kelurahan E|0,4237|0,0915|0,4237|0,4266|
|Jumlah|4,6321|1,0000|0,9930|1,0000|



**Tabel 3. 6 Centroid awal hasil K-Means++** 

|Centroid|Objek terpilih|X1|X2|X3|X4|
|---|---|---|---|---|---|
|_μ_1|Kelurahan C|0,2500|0,0000|0,3333|0,3333|
|_μ_2|Kelurahan A|1,0000|1,0000|1,0000|1,0000|
|_μ_3|Kelurahan E|0,5000|0,5000|0,3333|0,6667|



lxxv 

<u>Langkah 4: perhitungan jarak Euclidean. Jarak setiap kelurahan ke ketiga centroid dihitung menggunakan Persamaan (3.4). Sebagai contoh, jarak Kelurahan B ke μ1 adalah √[(0,7500 − 0,2500)2 + (1,0000 − 0,0000)2 + (0,6667 − 0,3333)2 + (0,6667 − 0,3333)2] = √1,4723 = 1,2134; jarak ke μ2 adalah √0,2847 = 0,5336; dan jarak ke μ3 adalah √0,4237 = 0,6509. Hasil seluruh perhitungan jarak disajikan pada Tabel 3.7.</u> 

<u>Langkah 5: penentuan keanggotaan cluster. Setiap kelurahan ditempatkan pada centroid dengan jarak terkecil. Berdasarkan Tabel 3.7, Kelurahan C dan D menjadi anggota cluster 1, Kelurahan A dan B menjadi anggota cluster 2, dan Kelurahan E menjadi anggota cluster 3.</u> 

**Tabel 3. 7 Jarak Euclidean dan keanggotaan cluster pada iterasi pertama** 

|Kelurahan|d(_μ_1)|d(_μ_2)|d(_μ_3)|Cluster|
|---|---|---|---|---|
|||||terdekat|
|Kelurahan A|1,5657|0,0000|1,0274|2|
|Kelurahan B|1,2134|0,5336|0,6509|2|
|Kelurahan C|0,0000|1,5657|0,6509|1|
|Kelurahan E|0,5336|2,0000|1,0274|1|
|Kelurahan D|0,6509|1,0274|0,0000|3|



<u>Langkah 6: pembaruan centroid. Centroid baru dihitung sebagai rata-</u> 

<u>rata nilai anggota setiap cluster menggunakan Persamaan (3.5). Sebagai contoh, nilai X1 pada μ1 yang baru adalah (0,2500 + 0,0000) ÷ 2 = 0,1250 dan nilai X3 pada μ2 yang baru adalah (1,0000 + 0,6667) ÷ 2 = 0,8334. Seluruh centroid baru disajikan pada Tabel 3.8.</u> 

**Tabel 3. 8 Centroid baru hasil iterasi pertama** 

|Centroid|Anggota cluster|X1|X2|X3|X4|
|---|---|---|---|---|---|
|_μ_1|Kelurahan C, D|0,1250|0,0000|0,1667|0,1667|
|_μ_2|Kelurahan A, B|0,8750|1,0000|0,8334|0,8334|
|_μ_3|Kelurahan E|0,5000|0,5000|0,3333|0,6667|
|Iterasi|dilanjutkan denga|n menghitu|ng kembali|jarak setiap|kelurahan|



lxxvi 

<u>terhadap centroid baru. Pada simulasi ini, iterasi kedua menghasilkan keanggotaan cluster yang sama dengan iterasi pertama sehingga kondisi konvergen tercapai dan proses dihentikan. Selanjutnya, centroid dibandingkan untuk menetapkan kategori kerawanan: cluster 2 yang memiliki rata-rata nilai centroid tertinggi ditetapkan sebagai kategori tinggi, cluster 3 sebagai kategori sedang, dan cluster 1 yang memiliki rata-rata terendah sebagai kategori rendah. Dengan demikian, Kelurahan A dan B tergolong tinggi, Kelurahan E tergolong sedang, serta Kelurahan C dan D tergolong rendah.</u> 

8. Evaluasi Silhouette Coefficient 

Setelah proses pengelompokan menggunakan algoritma K-Means Clustering selesai, tahap selanjutnya adalah melakukan evaluasi terhadap hasil pengelompokan menggunakan Silhouette Coefficient. Evaluasi ini bertujuan untuk mengetahui tingkat kemiripan data dalam cluster yang sama serta tingkat pemisahan data antara satu cluster dan cluster lainnya. Dalam penelitian ini, evaluasi dilakukan terhadap hasil pengelompokan kelurahan di Kota Sorong menjadi tiga cluster ((K=3)) berdasarkan empat variabel jumlah kasus CURAS tahun 2023, 2024, 2025, dan 2026. Perhitungan Silhouette Coefficient menggunakan data yang telah dinormalisasi dengan metode Min-Max dan label cluster yang dihasilkan oleh algoritma K-Means. 

Nilai Silhouette Coefficient berada pada rentang -1 hingga 1. Nilai yang mendekati 1 menunjukkan bahwa data cenderung lebih sesuai dengan cluster tempatnya berada dan memiliki pemisahan yang baik dari cluster terdekat. Nilai yang mendekati 0 menunjukkan adanya kemiripan atau tumpang tindih antarkelompok, sedangkan nilai negatif dapat menunjukkan bahwa suatu data lebih dekat dengan 

lxxvii 

cluster lain daripada cluster tempatnya dikelompokkan. Hasil evaluasi digunakan untuk membantu menilai kualitas pengelompokan yang terbentuk. Nilai Silhouette Coefficient selanjutnya disajikan dan dianalisis untuk mengetahui seberapa baik pemisahan tiga cluster yang dihasilkan. Evaluasi ini tidak secara langsung menentukan kategori tingkat kerawanan rendah, sedang, dan tinggi. Penetapan kategori tetap dilakukan melalui interpretasi karakteristik centroid setiap cluster. 

9. Interpretasi Hasil Cluster 

Interpretasi hasil cluster dilakukan dengan menganalisis nilai centroid dari tiga cluster yang dihasilkan oleh algoritma K-Means berdasarkan empat variabel jumlah kasus CURAS tahun 2023, 2024, 2025, dan 2026 (hasil annulisasi). Data yang digunakan dalam proses clustering telah dinormalisasi menggunakan metode Min-Max. Penetapan kategori dilakukan dengan membandingkan karakteristik centroid setiap cluster. Cluster dengan karakteristik jumlah kasus CURAS relatif paling rendah ditetapkan sebagai kategori rendah, cluster dengan karakteristik di antara kedua cluster lainnya ditetapkan sebagai kategori sedang, dan cluster dengan karakteristik jumlah kasus relatif paling tinggi ditetapkan sebagai kategori tinggi. 

Setelah kategori ditetapkan, setiap kelurahan diberi label sesuai dengan cluster tempatnya berada. Hasil pengelompokan tersebut kemudian diintegrasikan dengan data spasial batas administrasi kelurahan untuk divisualisasikan pada WebGIS Kota Sorong. 

10. Kategori Kerawanan 

Penentuan kategori kerawanan dilakukan setelah proses interpretasi hasil cluster selesai. Pada tahap ini, setiap cluster yang dihasilkan oleh algoritma K-Means diberikan kategori berdasarkan karakteristik centroid, yaitu rendah, sedang, atau 

lxxviii 

tinggi. Penetapan kategori dilakukan dengan membandingkan karakteristik jumlah kasus CURAS tahun 2023, 2024, 2025, dan 2026 pada setiap cluster. Karena variabel <u>yang digunakan berupa deret waktu jumlah kasus tahunan, pengelompokan dalam penelitian ini menangkap tingkat dan pola riwayat kasus setiap kelurahan. Cluster dengan nilai centroid rata-rata tertinggi pada keempat variabel, yaitu jumlah kasus yang relatif tinggi pada seluruh tahun pengamatan, ditetapkan sebagai kategori tinggi, dan sebaliknya untuk kategori rendah. Dengan demikian, kategori kerawanan dalam penelitian ini dimaknai sebagai tingkat kerawanan berdasarkan riwayat kejadian CURAS, bukan sebagai profil risiko komposit. Variabel lain seperti kepadatan penduduk, waktu kejadian, dan status penyelesaian kasus tidak digunakan dan dicatat sebagai batasan penelitian.</u> 

Selanjutnya, setiap kelurahan diberikan kategori kerawanan sesuai dengan keanggotaan clusternya. Hasil kategorisasi ini digunakan sebagai atribut dalam data spasial batas administrasi kelurahan dan menjadi dasar visualisasi peta tingkat kerawanan CURAS pada WebGIS Kota Sorong. 

11. Integrasi Peta WebGIS Per Kelurahan 

Tahap integrasi peta WebGIS dilakukan dengan menggabungkan hasil pengelompokan dan kategori tingkat kerawanan CURAS dengan data spasial batas administrasi kelurahan di Kota Sorong. Setiap kelurahan dihubungkan dengan hasil clustering yang telah dikategorikan menjadi tingkat kerawanan rendah, sedang, atau tinggi. Hasil integrasi tersebut selanjutnya divisualisasikan dalam bentuk peta tematik menggunakan WebGIS. Setiap kelurahan ditampilkan berdasarkan kategori tingkat kerawanannya sehingga pengguna dapat melihat persebaran tingkat kerawanan CURAS di Kota Sorong melalui peta berbasis web. 

lxxix 

## **3.2.5 Pengembangan Sistem Metode Prototype** 

Pada tahap pengembangan sistem, peneliti menggunakan metode Prototype sebagai model pengembangan perangkat lunak untuk merancang dan membangun Sistem Informasi Geografis (SIG) berbasis web untuk pemetaan wilayah rawan begal di Kota Sorong. Metode Prototype dipilih karena memungkinkan peneliti untuk mengembangkan rancangan awal sistem berdasarkan kebutuhan pengguna, kemudian melakukan evaluasi dan perbaikan secara bertahap hingga sistem yang dikembangkan sesuai dengan kebutuhan. 

## **A. Analisis kebutuhan sistem** 

Tahap analisis kebutuhan dilakukan untuk mengidentifikasi kebutuhan sistem berdasarkan tujuan penelitian dan kebutuhan pengguna. Analisis kebutuhan meliputi kebutuhan fungsional dan kebutuhan non-fungsional. Sistem yang dikembangkan memiliki dua jenis pengguna, yaitu Admin sebagai pengelola data sistem dan Masyarakat/Pengguna sebagai pengguna yang mengakses informasi wilayah rawan begal melalui WebGIS. 

1. Fungsional 

Kebutuhan fungsional merupakan kebutuhan yang berkaitan dengan fungsi atau proses yang harus dapat dilakukan oleh sistem. Kebutuhan fungsional pada Sistem Informasi Geografis pemetaan wilayah rawan begal di Kota Sorong meliputi: 

- 1) Admin 

   - a. Admin dapat melakukan login ke dalam sistem. 

   - b. Admin dapat mengelola data kasus begal (CURAS) pencurian dengan kekerasan, meliputi menambah, mengubah, dan menghapus data. 

lxxx 

   - c. Admin dapat mengelola data wilayah Kota Sorong, meliputi menambah, mengubah, dan menghapus data. 

   - d. Admin dapat menjalankan proses K-Means Clustering berdasarkan data kasus CURAS yang tersimpan di dalam sistem. Proses tersebut <u>dijalankan langsung oleh modul PHP pada sisi server tanpa menggunakan script eksternal.</u> 

   - e. Admin dapat melihat hasil K-Means Clustering berupa label cluster dan tingkat kerawanan (rendah, sedang, tinggi) pada setiap wilayah. 

   - f. Sistem menyimpan hasil clustering dan nilai Silhouette Coefficient ke dalam basis data MySQL secara otomatis setelah proses K-Means dijalankan admin, sehingga hasilnya dimuat oleh peta WebGIS <u>(Leaflet.js) dalam format GeoJSON melalui endpoint PHP</u> 

   - g. Admin dapat melihat peta hasil pemetaan wilayah rawan begal berdasarkan tingkat kerawanan. 

   - h. Admin dapat melihat nilai evaluasi hasil K-Means Clustering menggunakan Silhouette Coefficient melalui sistem untuk mengetahui kualitas pengelompokan yang dihasilkan. 

- 2) Pengguna 

   - a. Pengguna dapat mengakses halaman utama WebGIS. 

   - b. Pengguna dapat melihat peta wilayah rawan begal di Kota Sorong. 

   - c. Pengguna dapat melihat tingkat kerawanan wilayah berdasarkan hasil K-Means Clustering, yaitu rendah, sedang, dan tinggi. 

   - d. Pengguna dapat memilih wilayah pada peta untuk melihat informasi wilayah dan data kasus CURAS yang tersedia. 

lxxxi 

   - e. Pengguna dapat melihat informasi jumlah kasus CURAS pada setiap wilayah. 

   - f. Pengguna dapat menggunakan fitur pencarian untuk menemukan wilayah atau informasi yang tersedia pada sistem. 

2. Kebutuhan kualitas 

Kebutuhan kualitas merupakan persyaratan yang berkaitan dengan kualitas, keamanan, dan kemudahan penggunaan sistem. Pada pengembangan WebGIS pemetaan tingkat kerawanan begal (CURAS) per kelurahan di Kota Sorong, kebutuhan non-fungsional meliputi: 

- a. Responsivitas Tampilan: Sistem harus memiliki tampilan yang dapat menyesuaikan ukuran layar komputer, tablet, dan perangkat mobile sehingga peta dapat diakses dengan nyaman. 

- b. Waktu Muat Peta: Sistem harus dapat menampilkan peta WebGIS dalam waktu yang wajar agar pengguna dapat mengakses informasi tingkat kerawanan CURAS dengan nyaman. Kinerja pemuatan peta akan diperiksa melalui pengujian dengan memperhatikan waktu yang dibutuhkan hingga peta tampil pada halaman sistem. 

- c. Keamanan Password: Sistem harus menjaga keamanan akun admin dengan menyimpan password dalam bentuk hash, bukan teks biasa, di dalam basis data. Pada proses autentikasi, sistem melakukan verifikasi password untuk memastikan bahwa hanya pengguna dengan kredensial yang sesuai yang dapat mengakses halaman admin. 

- d. Privasi Data: Sistem harus menjaga kerahasiaan informasi sensitif yang terdapat dalam data kasus CURAS. Informasi yang ditampilkan 

lxxxii 

kepada masyarakat dibatasi pada data agregat per kelurahan, jumlah kasus yang relevan, dan kategori tingkat kerawanan hasil K-Means Clustering. Identitas korban serta informasi pribadi atau rincian kejadian yang tidak diperlukan tidak ditampilkan pada halaman publik. 

1. Perangkat Keras 

Perangkat keras yang digunakan dalam proses pengembangan sistem 

berupa laptop dengan spesifikasi sebagai berikut: 

   - a. Processor: Intel Core i3. 

   - b. Memori: RAM 8 GB. 

   - c. Penyimpanan: SSD 512 GB. 

2. Perangkat Lunak 

Perangkat lunak dan teknologi yang digunakan dalam pengembangan sistem meliputi: 

- a. Windows 11 

- b. Visual Studio Code 

- c. XAMPP 

- d. MySQL 

- e. PHP 

- f. HTML 

- g. CSS JavaScript 

- h. Leaflet.js 

- i. Figma 

lxxxiii 

## j. Draw.io 

## k. Google Chrome 

## **B. Perencanaan Cepat (** **_Quick Plan_ )** 

Tahap Quick Plan merupakan tahap perencanaan awal pengembangan prototype berdasarkan hasil analisis kebutuhan sistem yang telah dilakukan pada tahap Communication. Pada tahap ini, peneliti menyusun rencana pengerjaan sistem WebGIS pemetaan tingkat kerawanan begal (CURAS) per kelurahan di Kota Sorong. Perencanaan meliputi penentuan komponen sistem yang akan dikembangkan, urutan pengerjaan, serta kebutuhan rancangan yang akan digunakan sebagai dasar pembuatan prototype. 

Rencana pengerjaan sistem mencakup perancangan alur kerja menggunakan Flowchart, perancangan interaksi pengguna dengan sistem menggunakan Use Case Diagram, perancangan aktivitas sistem menggunakan Activity Diagram, perancangan struktur dan hubungan basis data menggunakan Entity Relationship Diagram (ERD), serta perancangan antarmuka (User Interface). Selain itu, perencanaan juga memperhatikan proses pengolahan data CURAS menggunakan algoritma K-Means Clustering dan integrasi hasil pengelompokan ke dalam peta WebGIS. 

Hasil dari tahap Quick Plan berupa rencana pengerjaan yang menjadi pedoman dalam tahap Modeling Quick Design, yaitu tahap penyusunan rancangan sistem secara lebih terperinci sebelum dilanjutkan ke tahap pembuatan prototype. 

## **C. Perancangan Prototype (Modeling Quick Design)** 

Tahap Modeling Quick Design merupakan tahap perancangan awal sistem berdasarkan hasil analisis kebutuhan dan perencanaan yang telah dilakukan pada tahap sebelumnya. Perancangan ini bertujuan untuk memberikan gambaran 

lxxxiv 

mengenai alur kerja sistem, interaksi pengguna dengan sistem, struktur basis data, serta tampilan antarmuka WebGIS pemetaan tingkat kerawanan begal (CURAS) per kelurahan di Kota Sorong sebelum dilakukan implementasi. 

Perancangan sistem meliputi Flowchart untuk menggambarkan alur proses sistem, Use Case Diagram untuk menggambarkan interaksi antara Admin dan Masyarakat/Pengguna dengan sistem, Activity Diagram untuk menggambarkan urutan aktivitas dalam proses sistem, Entity Relationship Diagram (ERD) untuk menggambarkan struktur dan hubungan antarentitas dalam basis data, serta perancangan antarmuka (User Interface) untuk memberikan gambaran awal tampilan sistem. 

Rancangan tersebut disesuaikan dengan kebutuhan pengelolaan data CURAS, penerapan algoritma K-Means Clustering, penetapan kategori tingkat kerawanan rendah, sedang, dan tinggi, serta visualisasi hasil pengelompokan pada peta WebGIS per kelurahan di Kota Sorong. Hasil perancangan ini selanjutnya digunakan sebagai pedoman dalam tahap Construction of Prototype, yaitu proses pembangunan prototype sistem. 

## **<u>D. Arsitektur Pemrosesan K-Means Clustering pada WebGIS</u>** 

<u>Pemrosesan algoritma K-Means Clustering dan Silhouette Coefficient pada penelitian ini dikoding secara native pada sisi server (back-end) menggunakan bahasa pemrograman PHP. Sistem tidak memanggil script engine eksternal seperti Python, Flask, atau R API, dan tidak menggunakan proses offline dengan impor tabel hasil ke basis data. Pilihan ini diambil karena objek analisis hanya berjumlah 41 kelurahan dengan 4 variabel sehingga beban komputasi sangat kecil, dan karena Admin dapat memperbarui data kasus CURAS sehingga pengelompokan perlu dapat</u> 

lxxxv 

<u>dijalankan ulang langsung dari sistem tanpa tahap ekspor dan impor data.</u> 

<u>Sebagai pembanding, pemrosesan secara offline menggunakan modul analitis (misalnya Python) yang hasilnya diimpor ke MySQL memang sesuai untuk data kriminalitas periodik yang bersifat statis karena tidak membebani server web. Namun, opsi tersebut tidak dipilih dalam penelitian ini dengan empat pertimbangan. Pertama, Admin dapat memperbarui data CURAS sehingga pengelompokan perlu diulang tanpa proses ekspor dan impor manual. Kedua, beban komputasi untuk matriks 41 x 4 sangat kecil sehingga tidak menimbulkan risiko performa. Ketiga, proses hanya dipicu oleh Admin, sedangkan pengguna publik hanya membaca hasil yang tersimpan. Keempat, seluruh alur berada dalam satu teknologi sehingga lebih sederhana dipelihara dan selaras dengan diagram sistem. Modul analitis eksternal tetap dapat digunakan sebagai pembanding untuk menguji ketepatan hasil perhitungan PHP.</u> 

<u>Arsitektur terdiri atas tiga lapisan. Pertama, lapisan presentasi pada peramban yang dibangun dengan HTML, CSS, JavaScript, dan Leaflet.js untuk menampilkan peta tematik per kelurahan serta dashboard Admin; peta memuat data GeoJSON kelurahan beserta atribut kategori kerawanan melalui permintaan HTTP ke endpoint PHP. Kedua, lapisan aplikasi pada server PHP yang terdiri atas endpoint publik bersifat baca saja (read-only) untuk menyajikan hasil clustering yang tersimpan, serta modul clustering yang hanya dapat dijalankan oleh Admin yang telah login. Ketiga, lapisan data pada MySQL yang menyimpan data kelurahan beserta geometri batas wilayah (GeoJSON), rekap kasus CURAS per kelurahan dan tahun (termasuk jumlah bulan data tahun berjalan), hasil clustering, serta catatan parameter dan nilai evaluasi setiap proses.</u> 

lxxxvi 

<u>Fungsi utama yang ditanamkan pada modul clustering PHP adalah sebagai berikut. Fungsi normalisasiMinMax() mengubah setiap variabel ke rentang 0 sampai 1. Fungsi jarakEuclidean() menghitung akar jumlah kuadrat selisih nilai antara dua vektor melalui perulangan terhadap keempat variabel, sebagaimana Persamaan (3.4). Fungsi inisialisasiKMeansPP() memilih centroid awal dengan K-Means++ menggunakan mt_srand() dengan seed tetap dan pemilihan acak berbobot P(x) sesuai Persamaan (3.3). Fungsi kmeans() menjalankan iterasi, yaitu menempatkan setiap kelurahan ke centroid terdekat, menghitung ulang centroid sebagai rata-rata anggota cluster (Persamaan 3.5), dan menghentikan perulangan ketika keanggotaan cluster tidak lagi berubah atau batas maksimum iterasi tercapai. Fungsi hitungWCSS() menghasilkan nilai WCSS untuk K = 1 sampai K = 6 sebagai data grafik Elbow. Fungsi hitungSilhouette() menghitung Silhouette Coefficient setiap objek beserta rata-ratanya. Fungsi tentukanKategori() mengurutkan centroid berdasarkan rata-rata nilai variabelnya untuk menetapkan kategori rendah, sedang, dan tinggi.</u> 

<u>Alur pemrosesan dimulai ketika Admin menjalankan proses K-Means Clustering pada dashboard. Server PHP membaca rekap CURAS dari MySQL, membentuk matriks data 41 x 4 (termasuk annualisasi X4), menjalankan fungsifungsi tersebut, lalu menyimpan label cluster, kategori kerawanan, nilai centroid, nilai WCSS, dan nilai Silhouette ke tabel hasil clustering dalam satu transaksi basis data. Apabila proses gagal, hasil clustering sebelumnya tetap dipertahankan. Pengguna publik tidak memicu proses komputasi; peta Leaflet.js hanya membaca hasil tersimpan dalam format GeoJSON melalui endpoint PHP sehingga waktu muat peta tidak dipengaruhi oleh proses clustering.</u> 

lxxxvii 

a. _Flowchart_ Sistem 

**Gambar 3. 3** **_Flowchart_** 

Flowchart sistem pada Gambar 3.3 menggambarkan alur penggunaan Sistem Informasi Geografis (SIG) berbasis web untuk pemetaan tingkat kerawanan begal atau pencurian dengan kekerasan (CURAS) di Kota Sorong. Proses dimulai ketika pengguna mengakses WebGIS, kemudian sistem menampilkan halaman utama. Pada halaman tersebut, pengguna dapat melihat peta, mencari kelurahan, dan melihat informasi wilayah yang tersedia dalam sistem. 

Pada alur Pengguna/Masyarakat, pengguna dapat melihat peta atau mencari kelurahan yang ingin diketahui. Setelah memilih kelurahan, sistem menampilkan informasi wilayah yang meliputi kategori tingkat kerawanan rendah, sedang, atau tinggi berdasarkan hasil K-Means Clustering. Sistem juga menampilkan informasi rekap kasus CURAS yang tersedia untuk kelurahan 

lxxxviii 

tersebut. 

Pada alur Admin, proses dimulai ketika Admin mengakses halaman login dan memasukkan username serta password. Sistem melakukan validasi terhadap data login yang dimasukkan. Apabila login gagal, sistem menampilkan pesan gagal login sehingga Admin dapat mencoba kembali. Apabila login berhasil, Admin diarahkan ke dashboard untuk memilih menu yang tersedia. 

Melalui dashboard, Admin dapat mengelola data rekap CURAS dan data wilayah. Pengelolaan data rekap CURAS meliputi penambahan, perubahan, dan penghapusan data, sedangkan pengelolaan data wilayah meliputi penambahan, perubahan, dan penghapusan data wilayah. Data yang telah dikelola akan disimpan dalam basis data dan dapat digunakan sesuai kebutuhan sistem. 

Selain mengelola data, Admin dapat menjalankan proses K-Means Clustering melalui menu yang tersedia. Sistem menggunakan data rekap CURAS yang telah tersimpan dalam basis data sebagai masukan untuk melakukan pengelompokan wilayah. Hasil proses tersebut berupa cluster yang kemudian diinterpretasikan menjadi kategori tingkat kerawanan rendah, sedang, atau tinggi berdasarkan karakteristik masing-masing cluster. Seluruh <u>proses pengelompokan dan evaluasi tersebut dijalankan oleh modul PHP pada sisi server dan hasilnya disimpan ke basis data MySQL, sehingga peta WebGIS hanya membaca hasil yang tersimpan sebagaimana dijelaskan pada arsitektur pemrosesan di atas.</u> 

Setelah proses pengelompokan selesai, sistem menghitung nilai evaluasi 

lxxxix 

menggunakan Silhouette Coefficient untuk mengetahui kualitas hasil clustering. Selanjutnya, hasil clustering beserta nilai Silhouette disimpan ke dalam basis data. Data hasil pengelompokan tersebut kemudian digunakan untuk memperbarui peta WebGIS sehingga informasi tingkat kerawanan yang ditampilkan pada peta sesuai dengan hasil clustering terbaru yang berhasil diproses dan disimpan. 

Setelah menyelesaikan suatu aktivitas, Admin dapat kembali ke menu untuk menjalankan fungsi lain, termasuk mengelola data atau menjalankan kembali proses K-Means Clustering apabila terdapat pembaruan data yang memerlukan pengelompokan ulang. Proses penggunaan sistem berakhir ketika pengguna atau Admin selesai menggunakan sistem. 

b. _Use Case_ Sistem 



<!-- Start of picture text -->
oe<br>N<br>outany Faaas -<br>“— =e eee Oe 7 ‘Wetnat Hast Cluster dan<br>. CeescnseontatSaé rena Seng 099),<br>at Tat<br>Metce aKa<br><!-- End of picture text -->

**Gambar 3. 4** **_Use Case Diagram_** 

xc 

Pada Gambar 3.4, Use Case Diagram menggambarkan interaksi antara dua aktor, yaitu User (Masyarakat/Pengguna) dan Admin, dengan sistem WebGIS pemetaan tingkat kerawanan begal atau pencurian dengan kekerasan (CURAS) di Kota Sorong. User berperan sebagai pihak yang mengakses informasi wilayah melalui WebGIS, sedangkan Admin bertanggung jawab mengelola data dan menjalankan proses analisis menggunakan algoritma K- Means Clustering. 

Pada sisi User, terdapat lima fungsi utama, yaitu melihat peta wilayah, mencari wilayah, melihat informasi wilayah, melihat tingkat kerawanan, dan melihat data kasus CURAS. Melalui fungsi tersebut, User dapat melihat persebaran kategori tingkat kerawanan pada setiap kelurahan di Kota Sorong. Kategori kerawanan yang ditampilkan terdiri atas rendah, sedang, dan tinggi berdasarkan hasil pengelompokan menggunakan K-Means Clustering. User juga dapat melihat informasi wilayah dan jumlah kasus CURAS yang tersedia pada sistem. 

Pada sisi Admin, proses dimulai dengan melakukan login menggunakan username dan password. Sistem melakukan validasi terhadap data login yang dimasukkan. Apabila login berhasil, Admin dapat mengakses dashboard untuk menggunakan fungsi pengelolaan data dan analisis. Admin memiliki kewenangan untuk mengelola data CURAS, yang meliputi penambahan, perubahan, dan penghapusan data kasus, serta mengelola data wilayah, yang meliputi penambahan, perubahan, dan penghapusan data wilayah. Data yang telah dikelola disimpan dalam basis data untuk digunakan dalam proses analisis dan penyajian informasi pada WebGIS. 

xci 

Selain mengelola data, Admin dapat menjalankan proses K-Means Clustering melalui sistem. Pada proses ini, sistem menggunakan data rekap kasus CURAS yang telah tersimpan dalam basis data untuk mengelompokkan wilayah berdasarkan variabel penelitian. Hasil pengelompokan kemudian diinterpretasikan menjadi kategori tingkat kerawanan rendah, sedang, atau tinggi. Admin dapat melihat hasil cluster beserta kategori kerawanan yang dihasilkan oleh sistem. Seluruh proses pengelompokan dan evaluasi tersebut <u>dijalankan oleh modul PHP pada sisi server dan hasilnya disimpan ke basis data MySQL, sehingga peta WebGIS hanya membaca hasil yang tersimpan sebagaimana dijelaskan pada arsitektur pemrosesan di atas.</u> 

Setelah proses clustering berhasil dilakukan, sistem menjalankan evaluasi menggunakan Silhouette Coefficient untuk menilai kualitas hasil pengelompokan. Hasil clustering dan nilai evaluasi disimpan dalam basis data. Hasil tersebut selanjutnya digunakan untuk menyajikan informasi tingkat kerawanan pada peta WebGIS sehingga User dapat melihat hasil pemetaan yang telah diperbarui. 

Secara keseluruhan, Use Case Diagram menunjukkan pembagian fungsi antara User dan Admin. User berfokus pada akses informasi dan visualisasi peta, sedangkan Admin bertanggung jawab atas pengelolaan data, pelaksanaan K-Means Clustering, serta pemeriksaan hasil clustering dan evaluasi Silhouette. Pembagian fungsi tersebut disusun agar proses pengelolaan data, analisis, evaluasi, dan penyajian informasi pada WebGIS saling terhubung sesuai dengan kebutuhan sistem. 

xcii 

## _c. Activity Diagram_ 



<!-- Start of picture text -->
SS ee al<br>|<br>Sa<br>ESS]Fi ==<br>ll aril<br>| erred><br>—<br>_———<br>——<br>=<br>ea]<br><!-- End of picture text -->

**Gambar 3. 5** **_Activity Diagram_** 

Pada sisi Pengguna, proses dimulai ketika pengguna mengakses WebGIS, kemudian sistem menampilkan halaman utama. Pengguna dapat memilih peta atau mencari wilayah, dan sistem menampilkan peta atau hasil pencarian. Setelah pengguna memilih wilayah, sistem menampilkan informasi wilayah, tingkat kerawanan (rendah, sedang, atau tinggi), dan data kasus pencurian dengan kekerasan (CURAS). Pengguna kemudian melihat informasi wilayah, tingkat kerawanan, dan data kasus CURAS tersebut, dan aktivitas pengguna selesai. 

Pada sisi Admin, proses dimulai dengan mengakses halaman login. Sistem menampilkan form login, lalu admin memasukkan username dan password untuk divalidasi oleh sistem. Jika data login tidak valid, sistem menampilkan pesan login gagal dan admin diminta memasukkan kembali username dan 

xciii 

password. Jika data login valid, sistem menampilkan dashboard admin, dan admin memilih salah satu menu, yaitu kelola data kasus CURAS, kelola data wilayah, atau proses K-Means Clustering. 

Pada menu kelola data kasus CURAS dan kelola data wilayah, admin dapat menambah, mengubah, dan menghapus data. Setiap perubahan diproses dan disimpan oleh sistem sehingga data yang tersimpan selalu terbarui. 

Pada menu proses K-Means Clustering, admin cukup menjalankan proses, sedangkan pengolahannya dilakukan oleh sistem. Sistem mengambil data CURAS dari basis data, menjalankan K-Means Clustering, dan menentukan kategori kerawanan (rendah, sedang, tinggi). Sistem kemudian menghitung evaluasi Silhouette untuk mengetahui kualitas pengelompokan, menyimpan hasil clustering dan nilai Silhouette ke basis data, serta memperbarui peta WebGIS. Setelah proses selesai, admin dapat melihat hasil cluster, kategori kerawanan, nilai Silhouette, dan peta WebGIS. 

Setelah menyelesaikan satu menu, sistem menanyakan apakah admin ingin menggunakan menu lain. Jika ya, admin kembali memilih menu pada dashboard. Jika tidak, aktivitas admin berakhir. 

- d. _<u>Entity</u> Relationship Diagram_ (ERD) 

Entity Relationship Diagram (ERD) merupakan diagram yang digunakan 

untuk menggambarkan entitas, atribut, serta hubungan antarentitas dalam perancangan basis data. Pada penelitian ini, ERD dirancang sebagai gambaran awal struktur basis data yang akan digunakan dalam pengembangan WebGIS pemetaan tingkat kerawanan begal atau pencurian dengan kekerasan (CURAS) per kelurahan di Kota Sorong. 

xciv 

Rancangan awal basis data mencakup entitas admin, kelurahan, data CURAS, rekap CURAS, proses clustering, dan hasil clustering. Entitas data CURAS dirancang untuk menyimpan informasi kejadian secara individual, sedangkan entitas rekap CURAS digunakan untuk menyusun data berdasarkan kelurahan dan periode pengamatan. Data rekapitulasi tersebut direncanakan menjadi masukan dalam analisis menggunakan algoritma K-Means Clustering. <u>Entitas rekap CURAS juga menyimpan jumlah bulan data pada tahun berjalan yang diperlukan untuk annualisasi variabel X4.</u> 

Selanjutnya, entitas proses clustering digunakan untuk mencatat pelaksanaan proses pengelompokan, sedangkan entitas hasil clustering digunakan untuk menyimpan hasil pengelompokan tingkat kerawanan setiap kelurahan. Hasil tersebut nantinya akan digunakan untuk menampilkan kategori kerawanan rendah, sedang, dan tinggi pada peta WebGIS. <u>Entitas proses clustering mencatat parameter pelaksanaan proses, yaitu jumlah cluster (K), nilai random seed, jumlah iterasi hingga konvergen, waktu proses, dan nilai Silhouette Coefficient.</u> 

## e. _User Interface_ (UI) 



<!-- Start of picture text -->
°s<br>=———|<br><!-- End of picture text -->

**Gambar 3. 6** **_User Interface_** 

xcv 

Pada Gambar tersebut ditampilkan rancangan antarmuka halaman utama WebGIS pemetaan tingkat kerawanan begal atau pencurian dengan kekerasan (CURAS) di Kota Sorong. Halaman utama merupakan tampilan awal yang dapat diakses oleh Pengguna maupun Admin. Pada halaman ini, Pengguna dapat melihat peta wilayah, mencari kelurahan, dan mengakses informasi wilayah yang tersedia pada sistem. Bagian utama halaman menampilkan pengenalan sistem dan pratinjau peta yang menggambarkan pembagian wilayah serta tingkat kerawanan. Pengguna dapat memilih kelurahan pada peta untuk melihat informasi wilayah, kategori tingkat kerawanan rendah, sedang, atau tinggi, serta data kasus CURAS yang tersedia. Sementara itu, Admin dapat mengakses halaman login untuk masuk ke dashboard dan menjalankan fungsi pengelolaan data serta proses K-Means Clustering. Rancangan halaman utama ini bertujuan memudahkan pengguna mengakses informasi persebaran tingkat kerawanan CURAS di Kota Sorong melalui WebGIS. 



<!-- Start of picture text -->
SS<br><!-- End of picture text -->

**Gambar 3. 7** **_Dashboard admin_** 

Pada Gambar tersebut ditampilkan rancangan antarmuka Dashboard Admin 

xcvi 

yang dapat diakses setelah Admin berhasil melakukan login. Dashboard ini berfungsi sebagai halaman utama bagi Admin untuk memantau informasi dan mengakses fitur pengelolaan serta analisis data CURAS. Pada bagian kiri terdapat menu navigasi, sedangkan bagian utama menampilkan kartu ringkasan informasi, grafik data kasus, panel hasil analisis, grafik Elbow, dan tabel data. 

Melalui dashboard ini, Admin dapat mengakses pengelolaan data kasus CURAS dan data wilayah, serta menjalankan proses K-Means Clustering menggunakan data yang tersimpan dalam basis data. Sistem kemudian menghasilkan kelompok wilayah beserta kategori tingkat kerawanan rendah, sedang, dan tinggi. Selanjutnya, sistem melakukan evaluasi menggunakan Silhouette Coefficient dan menyimpan hasil clustering beserta nilai evaluasinya ke dalam basis data. Hasil tersebut digunakan untuk memperbarui informasi tingkat kerawanan pada peta WebGIS agar dapat diakses oleh Pengguna. 

## **_E. Construction Of Prototype_** 

Tahap Construction of Prototype merupakan tahap pembangunan prototipe sistem berdasarkan rancangan yang telah dibuat pada tahap Modeling Quick Design. Pada tahap ini, rancangan sistem diwujudkan menjadi aplikasi WebGIS pemetaan tingkat kerawanan begal atau pencurian dengan kekerasan (CURAS) di Kota Sorong. 

Pembangunan prototipe meliputi pembuatan basis data untuk menyimpan data kasus CURAS, data wilayah, akun Admin, serta hasil analisis. Selanjutnya, dilakukan pengembangan antarmuka halaman utama, dashboard Admin, halaman pengelolaan data, dan halaman peta WebGIS sesuai dengan rancangan yang telah disusun. 

Pada tahap ini juga direncanakan implementasi fungsi pengelolaan data 

xcvii 

CURAS dan data wilayah, proses K-Means Clustering yang dijalankan oleh Admin, serta evaluasi hasil pengelompokan menggunakan Silhouette Coefficient. Hasil pengelompokan yang telah dikategorikan menjadi tingkat kerawanan rendah, sedang, dan tinggi selanjutnya diintegrasikan dengan data spasial batas administrasi kelurahan untuk ditampilkan pada peta WebGIS. 

Prototipe yang telah dibangun kemudian dilanjutkan ke tahap Development, Delivery & Feedback untuk memperoleh masukan dan melakukan perbaikan berdasarkan evaluasi terhadap prototipe yang dikembangkan. 

## **_F. Development, Delivery dan Feedback_** 

Tahap Development, Delivery & Feedback merupakan tahap evaluasi dan penyempurnaan prototipe yang telah dibangun. Pada tahap ini, prototipe WebGIS pemetaan tingkat kerawanan begal atau pencurian dengan kekerasan (CURAS) di Kota Sorong diperlihatkan kepada pengguna atau pihak terkait untuk memperoleh masukan mengenai fungsi, tampilan, dan kemudahan penggunaan sistem. 

Masukan yang diperoleh digunakan untuk mengidentifikasi kekurangan atau bagian sistem yang masih perlu diperbaiki. Apabila ditemukan ketidaksesuaian pada rancangan antarmuka, alur proses, atau fungsi sistem, maka perbaikan dilakukan dengan kembali ke tahap Modeling Quick Design. Pada tahap tersebut, rancangan yang memerlukan perubahan disesuaikan berdasarkan masukan yang diterima. Selanjutnya, prototipe diperbaiki pada tahap Construction of Prototype sesuai dengan rancangan terbaru. 

Proses evaluasi dan perbaikan dapat dilakukan secara berulang hingga prototipe memenuhi kebutuhan sistem yang telah ditetapkan. Setelah prototipe dinilai sesuai, sistem dilanjutkan ke tahap pengujian dan validasi untuk menilai fungsi, 

xcviii 

kemudahan penggunaan, serta kesesuaian hasil pemetaan dengan tujuan penelitian. 

## **3.2.6 Pengujian dan Validasi Sistem** 

Tahap pengujian dan validasi sistem dilakukan untuk memastikan bahwa WebGIS pemetaan tingkat kerawanan begal atau pencurian dengan kekerasan (CURAS) di Kota Sorong berfungsi sesuai dengan kebutuhan yang telah ditentukan. Pengujian dilakukan melalui Black Box Testing untuk memeriksa fungsi-fungsi sistem berdasarkan masukan (input) dan keluaran (output), serta System Usability Scale (SUS) untuk mengukur tingkat kemudahan penggunaan sistem dari sisi pengguna. Selain itu, dilakukan validasi kualitatif oleh pihak Polresta Sorong Kota untuk memperoleh masukan mengenai kesesuaian hasil pengelompokan K-Means Clustering dan kategori tingkat kerawanan wilayah yang ditampilkan pada WebGIS. Hasil dari tahap ini digunakan untuk mengetahui apakah sistem telah berjalan sesuai kebutuhan dan apakah terdapat perbaikan yang perlu dilakukan. 

## _a. Blackbox Testing_ 

Black Box Testing merupakan metode pengujian fungsionalitas sistem yang dilakukan dengan memeriksa kesesuaian antara masukan (input) dan keluaran (output) tanpa memeriksa kode program di dalam sistem. Pengujian dilakukan terhadap fitur Pengguna dan Admin pada WebGIS pemetaan tingkat kerawanan begal atau pencurian dengan kekerasan (CURAS) di Kota Sorong, meliputi akses informasi wilayah, pencarian wilayah, login Admin, pengelolaan data CURAS dan wilayah, proses K-Means Clustering, evaluasi Silhouette, serta penyimpanan dan penampilan hasil clustering pada peta WebGIS. 

Pengujian menggunakan teknik Equivalence Partitioning, yaitu membagi data masukan ke dalam kelompok yang diperkirakan memiliki perilaku sistem 

xcix 

yang sama. Pengujian mencakup positive case untuk memastikan sistem berjalan sesuai harapan pada masukan yang valid dan negative case untuk memastikan sistem menangani masukan yang tidak valid atau kondisi yang tidak memenuhi persyaratan. Setiap skenario pengujian dipetakan ke kebutuhan fungsional yang relevan, kemudian hasil aktual dibandingkan dengan hasil yang diharapkan untuk menentukan apakah fungsi sistem berjalan sesuai dengan kebutuhan. 

**Tabel 3. 9 Skenario pengujian** 

|Fitur|Skenario pengujian|Jenis|Hasil yang dihar|apkan|
|---|---|---|---|---|
|Login<br>admin|Memasukkan akun yang<br>benar|Positif|Sistem<br>me<br>dashboard Admin|mbuka|
|Login<br>Admin|Memasukkan kata sandi<br>yang salah|Negatif|Sistem menolak<br>dan menampilkan<br>kesalahan|login<br>pesan|
|Pencarian<br>wilayah|Mencari nama kelurahan<br>yang tersedia|Positif|Informasi<br>kel<br>ditampilkan|urahan|
|Pencarian<br>wilayah|Mencari nama kelurahan<br>yang tidak tersedia|Negatif|Sistem menam<br>informasi<br>wilayah tidak dite|pilkan<br>bahwa<br>mukan|
|Data<br>CURAS|Menyimpan data dengan<br>format yang valid|Positif|Data tersimpan k<br>data|e basis|
|Data<br>CURAS|Memasukkan nilai jumlah<br>kasus negatif|Negatif|Sistem menolak<br>yang tidak valid|nilai|
|K-Means|Menjalankan<br>clustering<br>dengan<br>data<br>yang<br>memenuhi persyaratan|Positif|Sistem mengh<br>kelompok wilayah|asilkan<br>|
|K-Means|Menjalankan<br>clustering<br>ketika<br>data<br>belum<br>memenuhi persyaratan|Negatif|Sistem menolak<br>dan menampilkan<br>yang sesuai|proses<br>pesan|
|Silhouett<br>e|Mengevaluasi<br>hasil<br>clustering yang memenuhi<br>persyaratan|Positif|Sistem mengh<br>nilai evaluasi|asilkan|
|Peta<br>WebGIS|Membuka peta setelah hasil<br>clustering tersedia|Positif|Peta<br>menam<br>kategori<br>kera<br>sesuai hasil<br>tersimpan|pilkan<br>wanan<br>yang|



## _b. Usability Testing_ 

Usability Testing dilakukan untuk mengetahui tingkat kemudahan 

penggunaan dan penerimaan pengguna terhadap Sistem Informasi Geografis 

c 

berbasis web untuk pemetaan tingkat kerawanan begal (CURAS) per kelurahan di Kota Sorong. Pengujian dilakukan dengan meminta responden mencoba sistem secara langsung berdasarkan fitur yang tersedia, seperti mengakses halaman utama, melihat peta persebaran tingkat kerawanan CURAS per kelurahan, mencari atau memilih wilayah, serta melihat informasi kasus CURAS dan hasil pengelompokan tingkat kerawanan wilayah menggunakan algoritma K-Means Clustering. 

Setelah mencoba sistem, responden diminta mengisi kuesioner System Usability Scale (SUS) yang terdiri atas 10 pernyataan untuk menilai kemudahan penggunaan, konsistensi, dan kenyamanan dalam berinteraksi dengan sistem. Hasil kuesioner kemudian dihitung menggunakan aturan penilaian SUS untuk memperoleh skor usability sistem. Skor tersebut digunakan sebagai dasar untuk mengevaluasi tingkat penerimaan pengguna terhadap WebGIS yang dikembangkan _._ 

ci 

## **DAFTAR PUSTAKA** 

- Abdurrahman, A. R., Rizki, M. B., Pradana, R. B., Fitri, A. S., Informasi, S., Raya, J., Madya, R., Anyar, G., Surabaya, K., Rawan, Z., Informasi, T., & Surabaya, K. (2025). _Perancangan sistem informasi geografis wilayah rawan pembegalan menggunakan metode aaod_ . _9_ (1), 1643–1650. 

- Adham, M. F. (2024). _Analisis Implementasi Sistem Informasi : Studi Literatur_ . _5_ (1), 264–275. 

- Bekti et al. (2024). _Bekti, RD, Zulfahmi, RN, Daul, MK, Pradnyaana, WJ, & Sutanta, E. (2024). SISTEM INFORMASI BERBASIS WEBSITE UNTUK PEMETAAN WILAYAH BERDASARKAN CLUSTERING KERENTANAN KRIMINALITAS. Jurnal Informatika Teknologi dan Sains (Jinteks) . 6_ , 620–626. 

- Chantha Wongoutong. (2024). _The impact of neglecting feature scaling in k-means clustering_ . 1–19. https://doi.org/10.1371/journal.pone.0310839 

- Esri, A., & Paper, W. (1998). _ESRI Shapefile Technical Description_ . _July_ . 

- Fatimah, S., & Sukmawati, R. A. (2025). _Implementasi Canva dan Java Script untuk Pengembangan Media Pembelajaran Interaktif Berbasis Web Pada Materi Interaksi Makhluk Hidup dengan Lingkungannya dengan Metode Tutorial_ . _5_ , 183–194. 

- Firnando, J., Franko, B., Tanzil, S. P., Wilyanto, N., Tan, C., & Kom, E. H. M. (2023). _Pembuatan Website Menggunakan Visual Studio Code di SMA Xaverius 3 Palembang_ . _3_ (1), 1–8. 

- Hartanto et al. (2024). _PEMANFAATAN LEAFLET JS DALAM IMPLEMENTASI SISTEM_ . _5_ (1), 1–8. 

- Hendartie, S., Jayanti, S., & Sutejo, H. (2023). _PENGUJIAN APLIKASI PENERIMAAN MAHASISWA BARU ( PMB ) STMIK PALANGKARAYA MENGGUNAKAN BLACK BOX TESTING ( Testing the STMIK Palangkaraya New Student Admission Application Using Black Box Testing )_ . _5_ (2), 31–40. 

- Hipp, J. R., & Williams, S. A. (2020). _Advances in Spatial Criminology : The Spatial Scale of Crime_ . _3_ , 75–95. 

- Hofifah, B., Dalafranka, M. L., & Informasi, J. S. (2023). _PERANCANGAN SISTEM_ 

cii 

_INFORMASI DATA PEGAWAI PADA_ . 436–443. 

- Irawan, H., Fawzi, M. I., & Hidayat, S. (2025). _Integration of K-Means Clustering and Elbow Method for Mapping Baccaurea spp . Distribution to Support Agroindustrial Development in West Sulawesi_ . _6_ (2), 1057–1068. 

- Ivan, M., Nugroho, P., Suwarno, J., Informatika, P. T., Komputer, F. I., & Pamulang, U. (2024). _Implementasi Metode Prototipe dalam Perancangan Sistem Penerimaan Peserta Didik Baru_ . _34_ (2), 65–74. 

- Jane, E., Cruz, O. Dela, & Pecson, R. C. (2026). _European Journal of Social Sciences Studies MAPPING CRIME HOTSPOTS IN DAVAO CITY : A SPATIAL ANALYSIS_ . _16_ , 355–371. https://doi.org/10.46827/ejsss.v12i4.2293 

- Karim, S., Prasetya, F. V. A. S., & Sundarti, A. (2024). _Web-Based Mapping of Crime-Prone Areas in Samarinda Seberang and Loa Janan Ilir Districts , Samarinda Citys_ . _8_ (1), 106–114. 

- M.Hafizh, T. N. (2021). _Kata kunci : 9_ (2), 47–56. 

- Mardiansyah, A., Kasah, B. N., Zamzami, H. R., & Yasin, M. (2024). _Pengembangan Dasar HTML Dan CSS : Langkah Pertama Dalam Pengembangan Web_ . _2_ (03), 281–286. 

- Moser, J. (2025). _Choropleth Maps : Critical Reflections on the Frequently Used Representation Method in an Educational Context_ . _75_ , 191–204. https://doi.org/10.1007/s42489-025-00203-2 

- Mukhlis, I. R., Satibi, I. F., Sembilu, N., & Rahmawati, R. (2024). _RANCANGAN BASIS DATA ABSENSI PEGAWAI MENGGUNAKAN MYSQL DENGAN CONCEPTUAL DATA MODEL ( CDM ), PHYSICAL DATA MODEL ( PDM ), DAN ENTITY RELATIONSHIP DIAGRAM ( ERD )_ . _6_ (2), 1–17. 

- Munir, A. Q. (2021). _INVENTARISASI DATA IRIGASI GEOGRAFI UNTUK MENDUKUNG_ . _8_ (2), 157–162. 

- Oktavianus, D., Pius, Y., Kelen, K., Kadek, A., & Lestari, D. (2023). _HUKUM POLRES MALAKA BERBASIS WEB MENGGUNAKAN METODE RAPID APPLICATION DEVELOPMENT ( RAD )_ . _5_ (3), 299–308. 

- Rahardi et al. (2022). _PEMETAAN JARINGAN PELANGGAN INDIHOME BERBASIS WEB DI PT . TELKOM_ . _5_ (1), 14–22. 

ciii 

- Ramdani, M. R., Agustin, C., Piksi, P., Bandung, G., Bandung, K., & Informasi, S. (2023). _Perancangan Sistem Informasi Website Multiuser Menggunakan PHP-HTML Dan Pengolahan Data Menggunakan Google Data Studio Di BKB Nurul Fikri_ . _10_ (3), 312–321. 

- Rianda et al. (2024). _Rewang Rencang : Jurnal Hukum Lex Generalis. Vol.5. No.7 (2024) Tema/Edisi : Hukum Pidana (Bulan Ketujuh) https://jhlg.rewangrencang.com/_ . _5_ (7), 1–28. 

- Risawandi & Afrillia, . (2022). _JITE ( Journal of Informatics and Telecommunication Engineering ) Geographic Information System Mapping Of Criminality Villed Areas_ . _5_ (January), 442–451. 

- Rousseeuw, P. J. (1987). _Silhouettes : a graphical aid to the interpretation and validation of cluster analysis_ . _20_ , 53–65. 

- Setiawan, R., & Salam, B. (2021). _Sistem Informasi Geografis Daerah Rawan Kriminalitas di Kabupaten Garut_ . _18_ (1), 10–17. 

- Sinlae, F., Bowono, P., Christian, H. R., & Elfan, A. (2024). _Pelatihan Dalam Desain Website Menggunakan HTML dan CSS_ . _3_ (2), 173–183. 

- Siregar, R. S., Harahap, A. M., Sibarani, F. H., Studi, P., Informasi, S., Islam, U., & Sumatera, N. (2025). _Penerapan geofence pada sistem informasi geografis pemetaan daerah rawan begal kriminalitas di wilayah polres medan belawan_ . _16_ (c), 116–129. 

- Siregar, U. K., Sitakar, T. A., Haramain, S., Nur, Z., & Lubis, S. (2024). _Pengembangan database Management system menggunakan My SQL_ . _1_ (1), 8– 12. 

- Sulistina, S., Eko, P., Utomo, P., & Hutabarat, B. F. (2025). _Klasterisasi Wilayah Rawan Kriminalitas Di Kota Jambi ( 2022-2024 )_ . _10_ (2), 546–560. 

- Suprojo et al. (2021). _1 , 1 , 1 1_ . _04_ (02). 

- Tendean, C. O., Sangkop, F. I., & Rantung, V. P. (2023). _APLIKASI PEMETAAN PERTAMBANGAN BERBASIS WEB GIS ( GEOGRAPHIC INFORMATION SYSTEM ) DI SULAWESI UTARA_ . _4_ (2), 124–131. https://doi.org/10.53682/gjppg.v4i2.7327 

- Uma, M. R., Suhendra, C. D., Limbong, J. J. A., Informatika, T., Teknik, F., & Papua, 

civ 

U. (2025). _A NALISIS K LASTERISASI D AFTAR P EMILIH K ABUPATEN M ANOKWARI M ENGGUNAKAN M ETODE K-M EANS C LUSTERING B ERBASIS E LBOW M ETHOD_ . _19_ , 105–116. 

Watrianthos, R., & Suryadi, S. (2023). _Pemetaan Tingkat Kriminalitas di Indonesia : Analisis Spasial dengan Pendekatan SIG pada Tingkat Provinsi_ . _4_ (2), 353–360. 

Weisburd, D., Zastrow, T., Kuen, K., & Andresen, M. A. (2024). _Aggression and Violent Behavior Crime concentrations at micro places : A review of the evidence_ . _78_ (January). 

cv 

