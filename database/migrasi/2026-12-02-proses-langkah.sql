-- menambah kolom progres langkah pada database yang dibuat sebelum kolom ini ada
ALTER TABLE proses_clustering ADD COLUMN langkah TINYINT NOT NULL DEFAULT 0 AFTER status;
