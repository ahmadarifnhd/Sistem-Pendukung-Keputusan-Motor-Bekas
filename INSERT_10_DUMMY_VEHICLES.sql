-- ============================================================================
-- TUKUMOBIL - INSERT 10 DUMMY VEHICLES (MOBIL BEKAS)
-- ============================================================================
-- Database: tukumobil
-- Table: alternatifs
-- Purpose: Add 10 diverse used vehicles for testing SAW algorithm
-- Created: 12 November 2025
-- ============================================================================

-- Clear existing data (optional - uncomment if needed)
-- DELETE FROM alternatifs WHERE id > 5;

-- ============================================================================
-- 10 DUMMY VEHICLES DATA
-- ============================================================================

-- Vehicle 1: Daihatsu Xenia (Ekonomis, Keluarga)
INSERT INTO
    `alternatifs` (
        `id`,
        `nama`,
        `C1`,
        `C2`,
        `C3`,
        `C4`,
        `C5`,
        `C6`,
        `created_at`,
        `updated_at`
    )
VALUES (
        6,
        'Daihatsu Xenia 1.0 L',
        '95000000',
        '220000',
        '2019',
        '990',
        '7',
        'Bensin',
        NOW(),
        NOW()
    );

-- Vehicle 2: Suzuki Ertiga (MPV Budget)
INSERT INTO
    `alternatifs` (
        `id`,
        `nama`,
        `C1`,
        `C2`,
        `C3`,
        `C4`,
        `C5`,
        `C6`,
        `created_at`,
        `updated_at`
    )
VALUES (
        7,
        'Suzuki Ertiga 1.4 GL',
        '125000000',
        '180000',
        '2020',
        '1368',
        '7',
        'Bensin',
        NOW(),
        NOW()
    );

-- Vehicle 3: Chevrolet Aveo (Sedan Terjangkau)
INSERT INTO
    `alternatifs` (
        `id`,
        `nama`,
        `C1`,
        `C2`,
        `C3`,
        `C4`,
        `C5`,
        `C6`,
        `created_at`,
        `updated_at`
    )
VALUES (
        8,
        'Chevrolet Aveo 1.4 LS',
        '75000000',
        '280000',
        '2018',
        '1400',
        '5',
        'Bensin',
        NOW(),
        NOW()
    );

-- Vehicle 4: Hyundai i10 (City Car)
INSERT INTO
    `alternatifs` (
        `id`,
        `nama`,
        `C1`,
        `C2`,
        `C3`,
        `C4`,
        `C5`,
        `C6`,
        `created_at`,
        `updated_at`
    )
VALUES (
        9,
        'Hyundai i10 1.1 MT',
        '110000000',
        '150000',
        '2022',
        '1100',
        '5',
        'Bensin',
        NOW(),
        NOW()
    );

-- Vehicle 5: Isuzu Panther (Diesel MPV)
INSERT INTO
    `alternatifs` (
        `id`,
        `nama`,
        `C1`,
        `C2`,
        `C3`,
        `C4`,
        `C5`,
        `C6`,
        `created_at`,
        `updated_at`
    )
VALUES (
        10,
        'Isuzu Panther 2.5 Diesel',
        '135000000',
        '280000',
        '2017',
        '2500',
        '7',
        'Diesel',
        NOW(),
        NOW()
    );

-- Vehicle 6: Nissan March (City Car Modern)
INSERT INTO
    `alternatifs` (
        `id`,
        `nama`,
        `C1`,
        `C2`,
        `C3`,
        `C4`,
        `C5`,
        `C6`,
        `created_at`,
        `updated_at`
    )
VALUES (
        11,
        'Nissan March 1.2 XL',
        '130000000',
        '120000',
        '2023',
        '1200',
        '5',
        'Bensin',
        NOW(),
        NOW()
    );

-- Vehicle 7: Honda Jazz (Hatchback Populer)
INSERT INTO
    `alternatifs` (
        `id`,
        `nama`,
        `C1`,
        `C2`,
        `C3`,
        `C4`,
        `C5`,
        `C6`,
        `created_at`,
        `updated_at`
    )
VALUES (
        12,
        'Honda Jazz 1.5 RS',
        '145000000',
        '95000',
        '2021',
        '1496',
        '5',
        'Bensin',
        NOW(),
        NOW()
    );

-- Vehicle 8: Mazda CX-5 (SUV Midsize)
INSERT INTO
    `alternatifs` (
        `id`,
        `nama`,
        `C1`,
        `C2`,
        `C3`,
        `C4`,
        `C5`,
        `C6`,
        `created_at`,
        `updated_at`
    )
VALUES (
        13,
        'Mazda CX-5 2.5 SkyActiv',
        '320000000',
        '60000',
        '2024',
        '2500',
        '5',
        'Bensin',
        NOW(),
        NOW()
    );

-- Vehicle 9: Mitsubishi Outlander (Family SUV)
INSERT INTO
    `alternatifs` (
        `id`,
        `nama`,
        `C1`,
        `C2`,
        `C3`,
        `C4`,
        `C5`,
        `C6`,
        `created_at`,
        `updated_at`
    )
VALUES (
        14,
        'Mitsubishi Outlander 2.0',
        '240000000',
        '140000',
        '2020',
        '2000',
        '7',
        'Bensin',
        NOW(),
        NOW()
    );

-- Vehicle 10: Toyota Fortuner (Premium SUV)
INSERT INTO
    `alternatifs` (
        `id`,
        `nama`,
        `C1`,
        `C2`,
        `C3`,
        `C4`,
        `C5`,
        `C6`,
        `created_at`,
        `updated_at`
    )
VALUES (
        15,
        'Toyota Fortuner 2.8 Diesel',
        '385000000',
        '75000',
        '2023',
        '2755',
        '7',
        'Diesel',
        NOW(),
        NOW()
    );

-- ============================================================================
-- END OF INSERT STATEMENTS
-- ============================================================================
-- Total Vehicles Added: 10
-- ID Range: 6 - 15
-- Categories: Economy, Family, Sedan, City Car, MPV, SUV
-- Fuel Types: Bensin (7 vehicles), Diesel (3 vehicles)
-- Price Range: 75 juta - 385 juta
-- Mileage Range: 60k - 280k km
-- Year Range: 2017 - 2024
-- ============================================================================

-- OPTIONAL: Verify inserted data
-- SELECT * FROM alternatifs WHERE id >= 6 ORDER BY id DESC;

-- OPTIONAL: Check SAW calculation with new data
-- Visit: http://localhost:8000/admin/saw/hitung