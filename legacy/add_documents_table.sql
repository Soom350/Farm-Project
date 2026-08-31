-- Table de suivi des documents PDF generes par commande
-- Compatible SQLite (projet actuel) et MySQL (production possible)

-- SQLite
CREATE TABLE IF NOT EXISTS order_documents (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    document_type TEXT NOT NULL CHECK (document_type IN ('receipt', 'invoice', 'packing_list')),
    file_path TEXT NOT NULL,
    generated_at TEXT NOT NULL DEFAULT (datetime('now')),
    UNIQUE (order_id, document_type),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS idx_order_documents_order_id ON order_documents(order_id);

-- MySQL (executer separement si besoin)
-- CREATE TABLE IF NOT EXISTS order_documents (
--     id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
--     order_id INT UNSIGNED NOT NULL,
--     document_type ENUM('receipt', 'invoice', 'packing_list') NOT NULL,
--     file_path VARCHAR(512) NOT NULL,
--     generated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
--     UNIQUE KEY uq_order_document (order_id, document_type),
--     CONSTRAINT fk_order_documents_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
-- ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
