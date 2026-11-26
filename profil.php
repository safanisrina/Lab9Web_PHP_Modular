
<section class="content">
    <h2>Profil Aplikasi</h2>

    <p>
        Lab9Web merupakan aplikasi praktikum
        Pemrograman Web yang dikembangkan
        menggunakan PHP dan MySQL.
    </p>

    <h3>Tujuan Aplikasi</h3>
    <p>
        Mempelajari modularisasi program,
        penggunaan function, template,
        dan routing pada PHP.
    </p>

    <p>Contoh format harga: 
        <?php echo formatRupiah(150000); ?>
    </p>
</section>

<h3>Pengujian Function Tambahan</h3>

<p>Konversi 30°C ke Fahrenheit:
    <?= konversiCelciusKeFahrenheit(30); ?>°F
</p>

<p>Status nilai 80:
    <?= e(tentukanStatusNilai(80)); ?>
</p>

<p>Total belanja 2 barang:
    <?= formatRupiah(hitungTotal(150000, 2)); ?>
</p>