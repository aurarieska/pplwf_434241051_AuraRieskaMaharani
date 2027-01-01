<?php
/*
 * interface Crudable
 * Flow   : mendeklarasikan kewajiban find_all(), find_by_id(), insert()
 * Logic  : hanya signature method; tidak ada isi dan tidak ada property.
 * Kenapa : menjadi kontrak operasi dasar terhadap table, sehingga setiap model yang implements
 *          Crudable pasti bisa dipanggil dengan cara yang sama.
 * Return : - (kontrak)
 */
interface Crudable {
    public function find_all(): array;
    public function find_by_id(int $id): ?array;
    public function insert(array $data): Respon;
}
