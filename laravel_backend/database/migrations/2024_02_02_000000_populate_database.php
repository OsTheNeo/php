<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Create (or replace) the PL/pgSQL function
        DB::unprepared(<<<'SQL'
DROP FUNCTION IF EXISTS populate_the_database(smallint);
CREATE OR REPLACE FUNCTION populate_the_database(n_of_recs smallint DEFAULT 100)
RETURNS VOID
AS
$$
DECLARE
    random_varchar_length_10 smallint;
    random_varchar_length_20 smallint;
    random_varchar_length_50 smallint;
    random_varchar_length_250 smallint;
    random_firstname varchar(10);
    random_lastname varchar(10);
    random_email varchar(20);
    random_product_name varchar(50);
    random_product_description text;
    random_product_price numeric(10, 2);
    random_order_date timestamp;
    random_quantity smallint;
    cus_id integer;
    ord_id integer;
    prd_id integer;
BEGIN
    FOR i IN 1..n_of_recs LOOP
        -- some random varchar length between 1 and 10/20/50/250
        random_varchar_length_10 := floor(random()*(10-1+1))+1;
        random_varchar_length_20 := floor(random()*(20-1+1))+1;
        random_varchar_length_50 := floor(random()*(50-1+1))+1;
        random_varchar_length_250 := floor(random()*(250-1+1))+1;

        -- populate customer
        random_firstname := array_to_string(array(SELECT chr((ascii('a') + round(random() * 25))::integer) FROM generate_series(1, random_varchar_length_10)), '');
        random_lastname  := array_to_string(array(SELECT chr((ascii('a') + round(random() * 25))::integer) FROM generate_series(1, random_varchar_length_10)), '');
        random_email     := array_to_string(array(SELECT chr((ascii('a') + round(random() * 25))::integer) FROM generate_series(1, random_varchar_length_20)), '');

        INSERT INTO customers VALUES (DEFAULT, random_firstname, random_lastname, random_email)
        RETURNING customer_id INTO cus_id;

        -- populate product
        random_product_name := array_to_string(array(SELECT chr((ascii('a') + round(random() * 25))::integer) FROM generate_series(1, random_varchar_length_50)), '');
        random_product_description := array_to_string(array(SELECT chr((ascii('a') + round(random() * 25))::integer) FROM generate_series(1, random_varchar_length_250)), '');
        random_product_price := floor(random()*(10000-25+1))+25;

        INSERT INTO products VALUES (DEFAULT, random_product_name, random_product_description, random_product_price)
        RETURNING product_id INTO prd_id;

        -- populate orders and order items for customer
        FOR j IN 1..random_varchar_length_250 LOOP
            random_order_date := timestamp '2023-01-01 00:00:00'
                                + random() * (timestamp '2024-01-01 00:00:00' - timestamp '2023-01-01 00:00:00');

            INSERT INTO orders VALUES (DEFAULT, cus_id, random_order_date)
            RETURNING order_id INTO ord_id;

            FOR k IN 1..random_varchar_length_10 LOOP
                random_quantity := floor(random()*(10-1+1))+1;
                INSERT INTO order_items VALUES (DEFAULT, ord_id, prd_id, random_quantity, random_product_price * random_quantity);
            END LOOP;
        END LOOP;
    END LOOP;
END;
$$
LANGUAGE plpgsql;
SQL);

        // Seed with N records (adjust as you like)
        DB::statement("SELECT populate_the_database(100);");
    }

    public function down(): void
    {
        // Drop the function on rollback
        DB::unprepared("DROP FUNCTION IF EXISTS populate_the_database(smallint);");
    }
};
