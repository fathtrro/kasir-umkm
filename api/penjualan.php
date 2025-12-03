<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$conn = getConnection();

if($method === 'GET') {
    if(isset($_GET['id'])) {
        // Get detail penjualan
        $stmt = $conn->prepare("
            SELECT 
                dp.*,
                p.NamaProduk,
                p.Harga
            FROM kasir_detailpenjualan dp
            JOIN kasir_produk p ON dp.ProdukID = p.ProdukID
            WHERE dp.PenjualanID = ?
        ");
        $stmt->execute([$_GET['id']]);
        $details = $stmt->fetchAll();
        
        sendResponse($details);
    } else {
        // Get all penjualan
        $stmt = $conn->query("
            SELECT 
                pj.*,
                pl.NamaPelanggan
            FROM kasir_penjualan pj
            LEFT JOIN kasir_pelanggan pl ON pj.PelangganID = pl.PelangganID
            ORDER BY pj.TanggalPenjualan DESC, pj.PenjualanID DESC
        ");
        $sales = $stmt->fetchAll();
        
        sendResponse($sales);
    }
}
?>