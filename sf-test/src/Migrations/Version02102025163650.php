<?php
public function up(Schema $schema): void
{
    $this->addSql('CREATE TABLE product (
        id UUID NOT NULL,
        name VARCHAR(255) NOT NULL,
        sku VARCHAR(255) NOT NULL,
        price DOUBLE PRECISION NOT NULL,
        created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL,
        updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL,
        PRIMARY KEY(id)
    )');
    $this->addSql('CREATE UNIQUE INDEX UNIQ_PRODUCT_SKU ON product (sku)');
}

?>