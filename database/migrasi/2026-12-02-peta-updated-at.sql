-- penanda versi cache peta: updated_at berpresisi mikrodetik pada kelurahan dan rekap_curas
ALTER TABLE kelurahan ADD COLUMN updated_at DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6);
ALTER TABLE rekap_curas MODIFY updated_at DATETIME(6) DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6);
