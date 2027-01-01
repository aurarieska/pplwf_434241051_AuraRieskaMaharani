<?php
/*
 * interface Crudable  [Tugas 1: ditambah update() dan delete()]
 * Flow   : mendeklarasikan kewajiban find_all(), find_by_id(), insert(), update(), delete()
 * Logic  : hanya signature method; setiap class konkret yang (melalui BaseModel) implements Crudable
 *          wajib menyediakan kelima method dengan parameter dan tipe kembalian yang sama persis.
 * Kenapa : kontrak CRUD lengkap menjamin semua model dapat diubah dan dihapus dengan cara yang seragam.
 * Return : - (kontrak)
 */
interface Crudable {
    public function find_all(): array;
    public function find_by_id(int $id): ?array;
    public function insert(array $data): Respon;
    public function update(int $id, array $data): Respon;
    public function delete(int $id): Respon;
}
