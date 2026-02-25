<?php
$namaSaya = "Cindy";

// ================= HALAMAN =================
$halaman = isset($_GET['page']) ? $_GET['page'] : 1;

// ================= JADWAL PELAJARAN =================
$jadwal = [
    "Senin" => ["Matematika","Matematika","Sejarah","PABP","PABP","PABP","Bahasa Inggris","Bahasa Inggris","Bahasa Indonesia","Bahasa Indonesia"],
    "Selasa" => ["IPAS","IPAS","IPAS","IPAS","PPS","PPS","Bahasa Jawa","Bahasa Jawa","Seni Musik","Seni Musik"],
    "Rabu" => ["PGD","PGD","PGD","PGD","PGD","PGD","GIM","GIM","GIM","GIM"],
    "Kamis" => ["Olahraga","Olahraga","Olahraga","Sejarah","Bahasa Inggris","Bahasa Inggris","Matematika","Matematika","Bahasa Indonesia","Bahasa Indonesia"],
    "Jumat" => ["Doa Pagi","Informatika","Informatika","KKA","KKA","IPAS","IPAS","PGD","PGD","Pulang"]
];

// ================= JADWAL PIKET =================
$piket = [
    "Senin" => ["Cindy","Shesanata","Tsabita","Naila","Kartika","Rasya","Yusuf","Habibi"],
    "Selasa" => ["Keisha","Shafanira","Aurora","Sila","Syauqi","Nail","Wahyu"],
    "Rabu" => ["Anin","Shifa","Tania","Fasya","Eka","Dzaky","Vino"],
    "Kamis" => ["Aida","Maharani","Alyaa","Denia","Ravid","Ibnu","Tegar"],
    "Jumat" => ["Aqila","Alais","Gendhis","Cloudya","Aziz","Raka","Rayhan"]
];
?>

<!DOCTYPE html>
<html>
<head>
<title>Jadwal Cindy</title>

<style>
body{
    font-family: Verdana;
    background:#ffe6f0;
}
.container{
    width:90%;
    margin:auto;
    background:white;
    padding:20px;
    border-radius:12px;
}
h2{
    text-align:center;
    background:#ff66b2;
    color:white;
    padding:10px;
    border-radius:8px;
}
table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}
th{
    background:#ffb3d9;
}
th,td{
    border:1px solid #444;
    padding:8px;
    text-align:center;
}
.highlight{
    background:yellow;
    font-weight:bold;
}
.tombol{
    text-align:center;
    margin-top:20px;
}
.btn{
    background:#ff66b2;
    color:white;
    padding:10px 16px;
    text-decoration:none;
    border-radius:8px;
    margin:5px;
    font-weight:bold;
}
.btn:hover{
    background:#e60073;
}
</style>
</head>

<body>
<div class="container">

<?php if($halaman == 1){ ?>
    <!-- ================= HALAMAN 1 : JADWAL PELAJARAN ================= -->
    <h2>Jadwal Pelajaran</h2>

    <table>
        <tr>
            <th>Jam</th>
            <?php foreach($jadwal as $hari => $mapel){ ?>
                <th><?= $hari ?></th>
            <?php } ?>
        </tr>

        <?php
        for($i=0;$i<10;$i++){
            echo "<tr>";
            echo "<td>".($i+1)."</td>";

            foreach($jadwal as $hari){
                echo "<td>".$hari[$i]."</td>";
            }

            echo "</tr>";
        }
        ?>
    </table>

    <div class="tombol">
        <a href="?page=2" class="btn">Selanjutnya ➜</a>
    </div>

<?php } elseif($halaman == 2){ ?>
    <!-- ================= HALAMAN 2 : JADWAL PIKET ================= -->
    <h2>Jadwal Piket</h2>

    <table>
        <tr>
            <th>Hari</th>
            <th>Petugas</th>
        </tr>

        <?php
        foreach($piket as $hari => $anggota){
            echo "<tr>";
            echo "<td>$hari</td>";
            echo "<td>";

            foreach($anggota as $orang){
                if($orang == $namaSaya){
                    echo "<span class='highlight'>$orang</span> ";
                } else {
                    echo "$orang ";
                }
            }

            echo "</td>";
            echo "</tr>";
        }
        ?>
    </table>

    <div class="tombol">
        <a href="?page=1" class="btn">⬅ Sebelumnya</a>
        <a href="index.php" class="btn">🏠 Kembali ke Biodata</a>
    </div>

<?php } ?>

</div>
</body>
</html>