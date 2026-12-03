<?php
// Halaman utama - Ontologi Negara (Asia)
require_once __DIR__ . '/koneksi.php';

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// ---------- 1. Ambil parameter dari URL (GET) ----------
$cariNegara   = trim($_GET['cari_negara'] ?? '');
$cariBahasa   = trim($_GET['cari_bahasa'] ?? '');
$cariMataUang = trim($_GET['cari_mata_uang'] ?? '');
$filterBenua  = trim($_GET['filter_benua'] ?? '');
$filterBentuk = trim($_GET['filter_bentuk'] ?? '');
$panjang      = (int)($_GET['panjang'] ?? 5);
$halaman      = max(1, (int)($_GET['hal'] ?? 1));
$idDetail     = (int)($_GET['detail'] ?? 0);
$idTriple     = (int)($_GET['triple'] ?? 0);

if (!in_array($panjang, [2, 5, 10], true)) {
    $panjang = 5;
}

// nyusun kondisi WHERE ----------
$where = [];
$params = [];
if ($cariNegara !== '')   { $where[] = 'n.nama_negara LIKE :cari_negara';      $params[':cari_negara']    = '%' . $cariNegara . '%'; }
if ($cariBahasa !== '')   { $where[] = 'bh.nama_bahasa LIKE :cari_bahasa';     $params[':cari_bahasa']    = '%' . $cariBahasa . '%'; }
if ($cariMataUang !== '') { $where[] = 'mu.nama_mata_uang LIKE :cari_mata_uang'; $params[':cari_mata_uang'] = '%' . $cariMataUang . '%'; }
if ($filterBenua !== '')  { $where[] = 'be.nama_benua = :filter_benua';        $params[':filter_benua']   = $filterBenua; }
if ($filterBentuk !== '') { $where[] = 'bp.nama_bentuk = :filter_bentuk';      $params[':filter_bentuk']  = $filterBentuk; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$baseFrom = "
    FROM negara n
    JOIN benua be ON n.id_benua = be.id_benua
    JOIN bentuk_pemerintahan bp ON n.id_bentuk = bp.id_bentuk
    JOIN bahasa bh ON n.id_bahasa = bh.id_bahasa
    JOIN mata_uang mu ON n.id_mata_uang = mu.id_mata_uang
    $whereSql
";

// menghitung total & halaman
$totalKeseluruhan = (int)$pdo->query('SELECT COUNT(*) AS c FROM negara')->fetch()['c'];

$stmtTotal = $pdo->prepare("SELECT COUNT(*) AS c $baseFrom");
$stmtTotal->execute($params);
$totalTersaring = (int)$stmtTotal->fetch()['c'];

$totalHalaman = max(1, (int)ceil($totalTersaring / $panjang));
if ($halaman > $totalHalaman) { $halaman = $totalHalaman; }
$mulai = ($halaman - 1) * $panjang;

//mengaambil data halaman ini ----------
$stmt = $pdo->prepare("
    SELECT n.id_negara, n.nama_negara, be.nama_benua, bp.nama_bentuk,
           bh.nama_bahasa, mu.nama_mata_uang
    $baseFrom
    ORDER BY n.nama_negara ASC
    LIMIT $mulai, $panjang
");
$stmt->execute($params);
$daftar = $stmt->fetchAll();

//memilih dropdown filter (dari database kamu)
$daftarBenua  = array_column($pdo->query('SELECT nama_benua FROM benua ORDER BY nama_benua')->fetchAll(), 'nama_benua');
$daftarBentuk = array_column($pdo->query('SELECT nama_bentuk FROM bentuk_pemerintahan ORDER BY nama_bentuk')->fetchAll(), 'nama_bentuk');

//rincian negara (jika tombol + ditekan - karena php )
function ambilNegara(PDO $pdo, int $id) {
    $st = $pdo->prepare("
        SELECT n.id_negara, n.nama_negara, n.nama_resmi, n.ibu_kota, n.jumlah_penduduk, n.luas_wilayah,
               be.nama_benua, bp.nama_bentuk, bh.nama_bahasa, mu.nama_mata_uang
        FROM negara n
        JOIN benua be ON n.id_benua = be.id_benua
        JOIN bentuk_pemerintahan bp ON n.id_bentuk = bp.id_bentuk
        JOIN bahasa bh ON n.id_bahasa = bh.id_bahasa
        JOIN mata_uang mu ON n.id_mata_uang = mu.id_mata_uang
        WHERE n.id_negara = :id
    ");
    $st->execute([':id' => $id]);
    return $st->fetch();
}
function ambilPerbatasan(PDO $pdo, int $id): array {
    $st = $pdo->prepare("
        SELECT n2.nama_negara
        FROM negara_berbatasan nb
        JOIN negara n2 ON n2.id_negara = IF(nb.id_negara_1 = :id1, nb.id_negara_2, nb.id_negara_1)
        WHERE nb.id_negara_1 = :id2 OR nb.id_negara_2 = :id3
        ORDER BY n2.nama_negara
    ");
    $st->execute([':id1' => $id, ':id2' => $id, ':id3' => $id]);
    return array_column($st->fetchAll(), 'nama_negara');
}

$detail = null;
$perbatasan = [];
if ($idDetail > 0) {
    $detail = ambilNegara($pdo, $idDetail);
    if ($detail) { $perbatasan = ambilPerbatasan($pdo, $idDetail); }
}

//ini fungsi Triple RDF (jika tombol "Lihat sebagai Triple RDF" ditekan)
$triples = [];
$namaTriple = '';
if ($idTriple > 0) {
    $n = ambilNegara($pdo, $idTriple);
    if ($n) {
        $namaTriple = $n['nama_negara'];
        $batas = ambilPerbatasan($pdo, $idTriple);
        $rapat = fn($t) => str_replace(' ', '', $t);
        $subjek = $rapat($n['nama_negara']);
        $triples[] = [$subjek, 'namaResmi', $n['nama_resmi']];
        $triples[] = [$subjek, 'ibuKota', $n['ibu_kota']];
        $triples[] = [$subjek, 'jumlahPenduduk', number_format((int)$n['jumlah_penduduk'], 0, ',', '.')];
        $triples[] = [$subjek, 'luasWilayah', number_format((float)$n['luas_wilayah'], 0, ',', '.') . ' km2'];
        $triples[] = [$subjek, 'terletakDi', $rapat($n['nama_benua'])];
        $triples[] = [$subjek, 'memilikiBentukPemerintahan', $rapat($n['nama_bentuk'])];
        $triples[] = [$subjek, 'menggunakanBahasa', $rapat($n['nama_bahasa'])];
        $triples[] = [$subjek, 'memilikiMataUang', $rapat($n['nama_mata_uang'])];
        foreach ($batas as $b) { $triples[] = [$subjek, 'berbatasanDengan', $rapat($b)]; }
    }
}

//agar sistem membuat URL (mempertahankan pencarian & filter)
function url(array $tambah = [], array $buang = []): string {
    global $cariNegara, $cariBahasa, $cariMataUang, $filterBenua, $filterBentuk, $panjang;
    $q = [
        'cari_negara' => $cariNegara, 'cari_bahasa' => $cariBahasa, 'cari_mata_uang' => $cariMataUang,
        'filter_benua' => $filterBenua, 'filter_bentuk' => $filterBentuk, 'panjang' => $panjang,
    ];
    $q = array_merge($q, $tambah);
    foreach ($buang as $k) { unset($q[$k]); }
    $q = array_filter($q, fn($v) => $v !== '' && $v !== null);
    return 'index.php' . ($q ? '?' . http_build_query($q) : '');
}

//Daftar nomor halaman dengan "..." (sama seperti versi sebelumnya)
$rentang = [];
for ($i = 1; $i <= $totalHalaman; $i++) {
    if ($i === 1 || $i === $totalHalaman || abs($i - $halaman) <= 1) {
        $rentang[] = $i;
    } elseif (end($rentang) !== '...') {
        $rentang[] = '...';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ontologi Negara Asia — Simatic Web</title>
<style>
<style>
  * { box-sizing: border-box; }

  body {
    margin: 0;
    background: #ffffff;
    color: #000000;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 15px;
    line-height: 1.5;
  }

  header.top {
    background: #ffffff;
    color: #000000;
    padding: 1.4rem 2rem 1rem;
    border-bottom: 2px solid #000000;
  }

  header.top h1 {
    font-size: 1.5rem;
    margin: 0 0 0.3rem;
    font-weight: bold;
  }
  header.top p {
    margin: 0;
    color: #000000;
    font-size: 0.92rem;
    max-width: 700px;
  }
  header.top .meta {
    margin-top: 0.6rem;
    font-size: 0.82rem;
    color: #333333;
  }

  main {
    max-width: 1180px;
    margin: 0 auto;
    padding: 1.6rem 2rem 3rem;
  }

  .panel {
    background: #ffffff;
    border: 1px solid #000000;
  }

  .toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.9rem 1rem;
    flex-wrap: wrap;
    gap: 0.6rem;
    border-bottom: 1px solid #000000;
  }
  .toolbar label {
    font-size: 0.9rem;
    color: #000000;
  }
  .toolbar select {
    font-family: inherit;
    font-size: 0.88rem;
    padding: 0.25rem 0.4rem;
    border: 1px solid #000000;
    background: #ffffff;
    color: #000000;
  }
  .toolbar .ringkas {
    font-size: 0.85rem;
    color: #000000;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9rem;
  }

  thead tr.judul th {
    background: #000000;
    color: #ffffff;
    text-align: left;
    padding: 0.6rem 0.8rem;
    font-weight: bold;
    font-size: 0.84rem;
  }
  thead tr.saring th {
    background: #ffffff;
    padding: 0.4rem 0.6rem;
    border-bottom: 1px solid #000000;
  }
  thead tr.saring input, thead tr.saring select {
    width: 100%;
    font-family: inherit;
    font-size: 0.84rem;
    padding: 0.3rem 0.4rem;
    border: 1px solid #000000;
    background: #ffffff;
    color: #000000;
  }
  thead tr.saring input::placeholder { color: #666666; }

  tbody td {
    padding: 0.65rem 0.8rem;
    border-bottom: 1px solid #000000;
    vertical-align: middle;
    color: #000000;
  }
  tbody tr:hover { background: #f2f2f2; }

  .btn-buka {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    border: 1px solid #000000;
    background: #ffffff;
    color: #000000;
    font-size: 1rem;
    line-height: 1;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  .btn-buka:hover { background: #000000; color: #ffffff; }
  .btn-buka.terbuka { background: #000000; color: #ffffff; }

  tr.baris-detail td {
    background: #fafafa;
    padding: 1rem 1.3rem 1.3rem 2.6rem;
    border-bottom: 1px solid #000000;
  }
  .kisi-detail {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.9rem;
  }
  .kotak-detail .label {
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    color: #333333;
    margin-bottom: 0.15rem;
  }
  .kotak-detail .nilai {
    font-size: 0.95rem;
    font-weight: bold;
    color: #000000;
  }
  .kotak-detail .nilai.kosong {
    font-weight: normal;
    color: #555555;
    font-style: italic;
  }
  .tombol-triple {
    margin-top: 1rem;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: #ffffff;
    border: 1px solid #000000;
    color: #000000;
    padding: 0.4rem 0.8rem;
    font-size: 0.82rem;
    cursor: pointer;
    font-family: inherit;
  }
  .tombol-triple:hover { background: #000000; color: #ffffff; }

  .kaki {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.9rem 1rem;
    font-size: 0.85rem;
    color: #000000;
    flex-wrap: wrap;
    gap: 0.6rem;
    border-top: 1px solid #000000;
  }
  .halaman { display: flex; gap: 0.3rem; }
  .halaman button {
    font-family: inherit;
    border: 1px solid #000000;
    background: #ffffff;
    color: #000000;
    padding: 0.3rem 0.65rem;
    font-size: 0.85rem;
    cursor: pointer;
  }
  .halaman button:hover:not(:disabled) { background: #f2f2f2; }
  .halaman button.aktif {
    background: #000000;
    color: #ffffff;
  }
  .halaman button:disabled { opacity: 0.4; cursor: default; }
  .halaman span.titik { padding: 0.3rem 0.2rem; color: #000000; }

  /* Modal Triple RDF */
  .latar {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    align-items: center;
    justify-content: center;
    z-index: 50;
    padding: 1rem;
  }
  .latar.tampil { display: flex; }
  .kotak-modal {
    background: #ffffff;
    border: 1px solid #000000;
    max-width: 640px;
    width: 100%;
    max-height: 85vh;
    overflow-y: auto;
    padding: 1.5rem;
  }
  .kotak-modal h2 {
    margin: 0 0 0.2rem;
    color: #000000;
    font-size: 1.2rem;
  }
  .kotak-modal .sub {
    color: #333333;
    font-size: 0.85rem;
    margin-bottom: 1rem;
  }
  table.tabel-triple { width: 100%; border-collapse: collapse; font-size: 0.86rem; }
  table.tabel-triple th {
    text-align: left;
    background: #000000;
    color: #ffffff;
    padding: 0.45rem 0.6rem;
    font-size: 0.76rem;
    text-transform: uppercase;
  }
  table.tabel-triple td {
    padding: 0.5rem 0.6rem;
    border-bottom: 1px solid #000000;
    color: #000000;
  }
  table.tabel-triple td.subjek { font-weight: bold; }
  table.tabel-triple td.predikat { font-family: 'Courier New', monospace; font-size: 0.85rem; }
  table.tabel-triple td.objek { color: #000000; }
  .tutup-modal {
    margin-top: 1.2rem;
    background: #000000;
    color: #ffffff;
    border: 1px solid #000000;
    padding: 0.5rem 1rem;
    cursor: pointer;
    font-family: inherit;
    font-size: 0.86rem;
  }
  .tutup-modal:hover { background: #333333; }

  .catatan-bawah {
    max-width: 1180px;
    margin: 0 auto 3rem;
    padding: 0 2rem;
    color: #000000;
    font-size: 0.82rem;
    line-height: 1.6;
  }

  @media (max-width: 760px) {
    .kisi-detail { grid-template-columns: repeat(2, 1fr); }
    main, header.top, .catatan-bawah { padding-left: 1.2rem; padding-right: 1.2rem; }
  }

  /* Tambahan untuk versi PHP biasa */
  a.btn-buka { text-decoration: none; }
  .halaman a, .halaman span.nonaktif {
    font-family: inherit;
    border: 1px solid #000000;
    background: #ffffff;
    color: #000000;
    padding: 0.3rem 0.65rem;
    font-size: 0.85rem;
    text-decoration: none;
  }
  .halaman a:hover { background: #f2f2f2; }
  .halaman a.aktif { background: #000000; color: #ffffff; }
  .halaman span.nonaktif { opacity: 0.4; }
  a.tombol-triple, a.tutup-modal { text-decoration: none; }
  a.tutup-modal { display: inline-block; }
  .tombol-cari {
    font-family: inherit; font-size: 0.85rem; padding: 0.3rem 0.8rem;
    background: #000000; color: #ffffff; border: 1px solid #000000; cursor: pointer;
  }
  .tombol-cari:hover { background: #333333; }
  a.reset { font-size: 0.85rem; color: #000000; margin-left: 0.5rem; }
  .latar.tampil { display: flex; }
</style>
</head>
<body>

<header class="top">
  <marquee><h1>Ontologi Negara — Kawasan Asia</h1></marquee>
  <p>Representasi relasional dari ontologi Protégé: Class Negara, Benua, Bentuk Pemerintahan, Bahasa, dan Mata Uang, beserta relasi antar-negara (berbatasanDengan).</p>
  <div class="meta">Praktikum Simatic Web (5TFMKK156) — Dr. Muhammad Ropianto, S.Kom., M.Kom</div>
</header>

<main>
  <form method="get" action="index.php">
  <div class="panel">
    <div class="toolbar">
      <div>
        <label>Tampilkan
          <select name="panjang">
            <?php foreach ([2, 5, 10] as $p): ?>
              <option value="<?= $p ?>" <?= $panjang === $p ? 'selected' : '' ?>><?= $p ?></option>
            <?php endforeach; ?>
          </select> data
        </label>
        <button type="submit" class="tombol-cari">Cari</button>
        <a class="reset" href="index.php">Reset</a>
      </div>
      <div class="ringkas">Total <?= $totalKeseluruhan ?> negara terdaftar dalam ontologi</div>
    </div>

    <table>
      <thead>
        <tr class="judul">
          <th style="width:40px;"></th>
          <th>Nama Negara</th>
          <th>Benua</th>
          <th>Bentuk Pemerintahan</th>
          <th>Bahasa</th>
          <th>Mata Uang</th>
        </tr>
        <tr class="saring">
          <th></th>
          <th><input type="text" name="cari_negara" value="<?= h($cariNegara) ?>" placeholder="Cari nama negara..."></th>
          <th>
            <select name="filter_benua">
              <option value="">Semua</option>
              <?php foreach ($daftarBenua as $b): ?>
                <option value="<?= h($b) ?>" <?= $filterBenua === $b ? 'selected' : '' ?>><?= h($b) ?></option>
              <?php endforeach; ?>
            </select>
          </th>
          <th>
            <select name="filter_bentuk">
              <option value="">Semua</option>
              <?php foreach ($daftarBentuk as $b): ?>
                <option value="<?= h($b) ?>" <?= $filterBentuk === $b ? 'selected' : '' ?>><?= h($b) ?></option>
              <?php endforeach; ?>
            </select>
          </th>
          <th><input type="text" name="cari_bahasa" value="<?= h($cariBahasa) ?>" placeholder="Cari bahasa..."></th>
          <th><input type="text" name="cari_mata_uang" value="<?= h($cariMataUang) ?>" placeholder="Cari mata uang..."></th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$daftar): ?>
          <tr><td colspan="6" style="text-align:center;color:#555555;padding:1.3rem;">Tidak ada data yang cocok dengan pencarian.</td></tr>
        <?php endif; ?>

        <?php foreach ($daftar as $row):
            $terbuka = $detail && (int)$row['id_negara'] === (int)$detail['id_negara'];
            // klik kedua pada tombol yang sedang terbuka = menutup rincian
            $linkTombol = $terbuka
                ? url(['hal' => $halaman > 1 ? $halaman : ''])
                : url(['hal' => $halaman > 1 ? $halaman : '', 'detail' => $row['id_negara']]);
        ?>
        <tr>
          <td><a class="btn-buka <?= $terbuka ? 'terbuka' : '' ?>" href="<?= h($linkTombol) ?>" title="Lihat rincian"><?= $terbuka ? '−' : '+' ?></a></td>
          <td><?= h($row['nama_negara']) ?></td>
          <td><?= h($row['nama_benua']) ?></td>
          <td><?= h($row['nama_bentuk']) ?></td>
          <td><?= h($row['nama_bahasa']) ?></td>
          <td><?= h($row['nama_mata_uang']) ?></td>
        </tr>
        <?php if ($terbuka): ?>
        <tr class="baris-detail">
          <td colspan="6">
            <div class="kisi-detail">
              <div class="kotak-detail"><div class="label">Nama Resmi</div><div class="nilai"><?= h($detail['nama_resmi']) ?></div></div>
              <div class="kotak-detail"><div class="label">Ibu Kota</div><div class="nilai"><?= h($detail['ibu_kota']) ?></div></div>
              <div class="kotak-detail"><div class="label">Jumlah Penduduk</div><div class="nilai"><?= number_format((int)$detail['jumlah_penduduk'], 0, ',', '.') ?> jiwa</div></div>
              <div class="kotak-detail"><div class="label">Luas Wilayah</div><div class="nilai"><?= number_format((float)$detail['luas_wilayah'], 0, ',', '.') ?> km²</div></div>
            </div>
            <div class="kotak-detail" style="margin-top:0.9rem;">
              <div class="label">Berbatasan Langsung Dengan</div>
              <div class="nilai <?= $perbatasan ? '' : 'kosong' ?>"><?= $perbatasan ? h(implode(', ', $perbatasan)) : 'Tidak ada data perbatasan darat' ?></div>
            </div>
            <a class="tombol-triple" href="<?= h(url(['hal' => $halaman > 1 ? $halaman : '', 'detail' => $detail['id_negara'], 'triple' => $detail['id_negara']])) ?>">&lt;/&gt; Lihat sebagai Triple RDF</a>
          </td>
        </tr>
        <?php endif; ?>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="kaki">
      <div>
        <?php if ($totalTersaring === 0): ?>
          Tidak ada data
        <?php else: ?>
          Menampilkan <?= $mulai + 1 ?> sampai <?= min($mulai + $panjang, $totalTersaring) ?> dari <?= $totalTersaring ?> data
        <?php endif; ?>
      </div>
      <div class="halaman">
        <?php if ($halaman > 1): ?>
          <a href="<?= h(url(['hal' => $halaman - 1])) ?>">Previous</a>
        <?php else: ?>
          <span class="nonaktif">Previous</span>
        <?php endif; ?>

        <?php foreach ($rentang as $item): ?>
          <?php if ($item === '...'): ?>
            <span class="titik">...</span>
          <?php else: ?>
            <a href="<?= h(url(['hal' => $item])) ?>" class="<?= $item === $halaman ? 'aktif' : '' ?>"><?= $item ?></a>
          <?php endif; ?>
        <?php endforeach; ?>

        <?php if ($halaman < $totalHalaman): ?>
          <a href="<?= h(url(['hal' => $halaman + 1])) ?>">Next</a>
        <?php else: ?>
          <span class="nonaktif">Next</span>
        <?php endif; ?>
      </div>
    </div>
  </div>
  </form>

  <div class="catatan-bawah">
    Catatan: tanda <strong>+</strong> di sisi kiri tiap baris membuka rincian negara
    (ibu kota, jumlah penduduk, luas wilayah, dan negara yang berbatasan langsung), sekaligus
    tautan untuk melihat data tersebut dalam bentuk triple RDF (Subjek–Predikat–Objek) sesuai
    representasi ontologi aslinya di Protégé.
  </div>
</main>

<?php if ($triples): ?>
<div class="latar tampil">
  <div class="kotak-modal">
    <h2>Triple RDF — <?= h($namaTriple) ?></h2>
    <div class="sub">Representasi Subjek – Predikat – Objek dari data negara ini.</div>
    <table class="tabel-triple">
      <thead><tr><th>Subjek</th><th>Predikat</th><th>Objek</th></tr></thead>
      <tbody>
        <?php foreach ($triples as [$s, $p, $o]): ?>
          <tr><td class="subjek"><?= h($s) ?></td><td class="predikat"><?= h($p) ?></td><td class="objek"><?= h($o) ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <a class="tutup-modal" href="<?= h(url(['hal' => $halaman > 1 ? $halaman : '', 'detail' => $idTriple], ['triple'])) ?>">Tutup</a>
  </div>
</div>
<?php endif; ?>

</body>
</html>
