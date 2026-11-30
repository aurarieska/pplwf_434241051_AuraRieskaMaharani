function total_percobaan(int $sukses, int $gagal): int { 
declare(stict_type=1)
    return $sukses + $gagal; 
} 
  
echo total_percobaan(5.3, 10);   // output: 15 
?> 