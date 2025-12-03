<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$conn = getConnection();

if($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    try {
        $conn->beginTransaction();
        
        // 1. Insert ke tabel penjualan
        $stmt = $conn->prepare(
            "INSERT INTO kasir_penjualan (TanggalPenjualan, TotalHarga, PelangganID) VALUES (?, ?, ?)"
        );
        $stmt->execute([
            date('Y-m-d'),
            $data['TotalHarga'],
            $data['PelangganID'] ?? null
        ]);
        
        $penjualanID = $conn->lastInsertId();
        
        // 2. Insert detail penjualan & update stok
        $stmtDetail = $conn->prepare(
            "INSERT INTO kasir_detailpenjualan (PenjualanID, ProdukID, JumlahProduk, Subtotal) VALUES (?, ?, ?, ?)"
        );
        
        $stmtUpdateStok = $conn->prepare(
            "UPDATE kasir_produk SET Stok = Stok - ? WHERE ProdukID = ?"
        );
        
        foreach($data['items'] as $item) {
            // Insert detail
            $stmtDetail->execute([
                $penjualanID,
                $item['ProdukID'],
                $item['JumlahProduk'],
                $item['Subtotal']
            ]);
            
            // Update stok
            $stmtUpdateStok->execute([
                $item['JumlahProduk'],
                $item['ProdukID']
            ]);
        }
        
        $conn->commit();
        
        sendResponse([
            'success' => true,
            'penjualanID' => $penjualanID,
            'message' => 'Transaksi berhasil'
        ], 201);
        
    } catch(Exception $e) {
        $conn->rollBack();
        sendResponse([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
}
?>