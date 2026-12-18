-- =====================================================================
-- Behind the Canvas — link existing paintings to their verified museums
-- =====================================================================
--
-- Run ONCE on the live `behindthecanvas` database (phpMyAdmin > SQL tab,
-- or: mysql -u btc_user -p behindthecanvas < museums_link_paintings.sql).
-- Requires the database schema from database.sql.
-- The museums.image column is already included in database.sql.
-- Do NOT run museums_migration.sql when setting up a fresh database.
--
-- What this script does:
--   * Reuses museum records that already exist (matched by name + city).
--     The existing "The National Gallery" record is reused and is never
--     modified, so its image (national_gallery.jpg) is kept.
--   * Inserts a museum ONLY if no matching record exists yet.
--     New museums get image = NULL (upload one later from the Admin page).
--   * Sets paintings.museum_id for verified paintings only. Each painting
--     is matched by its exact title AND its artist name, so a different
--     painting with the same title cannot be linked by mistake.
--
-- What this script never does:
--   * It never deletes or recreates any row.
--   * It never changes painting titles, years, images, descriptions,
--     artists or categories, and never changes painting IDs.
--   * It never updates an existing museum record.
--
-- It is safe to run more than once: the second run changes nothing.
--
-- Paintings intentionally left as "Not specified" (museum_id unchanged):
--   * Achilles Mourning Patroclus  - record says Jacques-Louis David, 1778,
--     but the image is Gavin Hamilton's "Achilles Lamenting the Death of
--     Patroclus" (1760-63). The record and image describe different works.
--   * The Abduction of Helen       - record says Guido Reni / 17th century,
--     but the image is a 19th-century copy after Reni (Victoria Art
--     Gallery, Bath), not Reni's original in the Louvre.
--   * The Son of Man               - in a private collection, not a museum.
-- =====================================================================

-- Make sure accented names (Stańczyk, Dalí, Österreichische) are read as UTF-8
-- regardless of the client's default character set.
SET NAMES utf8mb4;

START TRANSACTION;

-- ---------------------------------------------------------------------
-- 1. Museums: reuse existing records, insert only the missing ones
-- ---------------------------------------------------------------------

-- The National Gallery, London (existing record — reused, not modified)
INSERT INTO museums (museum_name, city, country, image)
SELECT 'The National Gallery', 'London', 'United Kingdom', NULL FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM museums
    WHERE museum_name IN ('The National Gallery', 'National Gallery',
                          'The National Gallery, London', 'National Gallery, London')
);
SET @m_national_gallery = (
    SELECT museum_id FROM museums
    WHERE museum_name IN ('The National Gallery', 'National Gallery',
                          'The National Gallery, London', 'National Gallery, London')
    ORDER BY (city = 'London') DESC, museum_id ASC
    LIMIT 1
);

-- Museum of Modern Art, New York
INSERT INTO museums (museum_name, city, country, image)
SELECT 'Museum of Modern Art (MoMA)', 'New York', 'United States', NULL FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM museums
    WHERE museum_name IN ('Museum of Modern Art (MoMA)', 'Museum of Modern Art',
                          'The Museum of Modern Art', 'MoMA')
      AND city IN ('New York', 'New York City')
);
SET @m_moma = (
    SELECT museum_id FROM museums
    WHERE museum_name IN ('Museum of Modern Art (MoMA)', 'Museum of Modern Art',
                          'The Museum of Modern Art', 'MoMA')
      AND city IN ('New York', 'New York City')
    ORDER BY museum_id ASC LIMIT 1
);

-- National Museum in Warsaw
INSERT INTO museums (museum_name, city, country, image)
SELECT 'National Museum in Warsaw', 'Warsaw', 'Poland', NULL FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM museums
    WHERE museum_name IN ('National Museum in Warsaw', 'National Museum, Warsaw', 'National Museum',
                          'Warsaw National Museum', 'Muzeum Narodowe w Warszawie')
      AND city IN ('Warsaw', 'Warszawa')
);
SET @m_warsaw = (
    SELECT museum_id FROM museums
    WHERE museum_name IN ('National Museum in Warsaw', 'National Museum, Warsaw', 'National Museum',
                          'Warsaw National Museum', 'Muzeum Narodowe w Warszawie')
      AND city IN ('Warsaw', 'Warszawa')
    ORDER BY museum_id ASC LIMIT 1
);

-- Belvedere, Vienna
INSERT INTO museums (museum_name, city, country, image)
SELECT 'Belvedere Museum', 'Vienna', 'Austria', NULL FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM museums
    WHERE museum_name IN ('Belvedere Museum', 'Belvedere', 'Upper Belvedere',
                          'Österreichische Galerie Belvedere')
      AND city IN ('Vienna', 'Wien')
);
SET @m_belvedere = (
    SELECT museum_id FROM museums
    WHERE museum_name IN ('Belvedere Museum', 'Belvedere', 'Upper Belvedere',
                          'Österreichische Galerie Belvedere')
      AND city IN ('Vienna', 'Wien')
    ORDER BY museum_id ASC LIMIT 1
);

-- Louvre, Paris
INSERT INTO museums (museum_name, city, country, image)
SELECT 'Louvre Museum', 'Paris', 'France', NULL FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM museums
    WHERE museum_name IN ('Louvre Museum', 'Louvre', 'The Louvre', 'Musée du Louvre')
      AND city = 'Paris'
);
SET @m_louvre = (
    SELECT museum_id FROM museums
    WHERE museum_name IN ('Louvre Museum', 'Louvre', 'The Louvre', 'Musée du Louvre')
      AND city = 'Paris'
    ORDER BY museum_id ASC LIMIT 1
);

-- National Museum of Norway (Nasjonalmuseet), Oslo
INSERT INTO museums (museum_name, city, country, image)
SELECT 'National Museum of Norway', 'Oslo', 'Norway', NULL FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM museums
    WHERE museum_name IN ('National Museum of Norway', 'National Museum', 'Nasjonalmuseet',
                          'National Museum of Art, Architecture and Design',
                          'National Gallery of Norway')
      AND city = 'Oslo'
);
SET @m_oslo = (
    SELECT museum_id FROM museums
    WHERE museum_name IN ('National Museum of Norway', 'National Museum', 'Nasjonalmuseet',
                          'National Museum of Art, Architecture and Design',
                          'National Gallery of Norway')
      AND city = 'Oslo'
    ORDER BY museum_id ASC LIMIT 1
);

-- Mauritshuis, The Hague
INSERT INTO museums (museum_name, city, country, image)
SELECT 'Mauritshuis', 'The Hague', 'Netherlands', NULL FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM museums
    WHERE museum_name IN ('Mauritshuis', 'Royal Picture Gallery Mauritshuis')
      AND city IN ('The Hague', 'Den Haag')
);
SET @m_mauritshuis = (
    SELECT museum_id FROM museums
    WHERE museum_name IN ('Mauritshuis', 'Royal Picture Gallery Mauritshuis')
      AND city IN ('The Hague', 'Den Haag')
    ORDER BY museum_id ASC LIMIT 1
);

-- ---------------------------------------------------------------------
-- 2. Link verified paintings (matched by exact title AND artist name)
--    Only paintings.museum_id is changed.
-- ---------------------------------------------------------------------

UPDATE paintings p JOIN artists a ON a.artist_id = p.artist_id
SET p.museum_id = @m_moma
WHERE TRIM(p.title) = 'The Starry Night' AND a.artist_name = 'Vincent van Gogh'
  AND @m_moma IS NOT NULL;

UPDATE paintings p JOIN artists a ON a.artist_id = p.artist_id
SET p.museum_id = @m_moma
WHERE TRIM(p.title) = 'The Persistence of Memory'
  AND a.artist_name IN ('Salvador Dalí', 'Salvador Dali')
  AND @m_moma IS NOT NULL;

UPDATE paintings p JOIN artists a ON a.artist_id = p.artist_id
SET p.museum_id = @m_warsaw
WHERE TRIM(p.title) IN ('Stańczyk', 'Stanczyk') AND a.artist_name = 'Jan Matejko'
  AND @m_warsaw IS NOT NULL;

UPDATE paintings p JOIN artists a ON a.artist_id = p.artist_id
SET p.museum_id = @m_belvedere
WHERE TRIM(p.title) = 'The Kiss' AND a.artist_name = 'Gustav Klimt'
  AND @m_belvedere IS NOT NULL;

UPDATE paintings p JOIN artists a ON a.artist_id = p.artist_id
SET p.museum_id = @m_louvre
WHERE TRIM(p.title) = 'Mona Lisa' AND a.artist_name = 'Leonardo da Vinci'
  AND @m_louvre IS NOT NULL;

UPDATE paintings p JOIN artists a ON a.artist_id = p.artist_id
SET p.museum_id = @m_national_gallery
WHERE TRIM(p.title) = 'The Execution of Lady Jane Grey' AND a.artist_name = 'Paul Delaroche'
  AND @m_national_gallery IS NOT NULL;

UPDATE paintings p JOIN artists a ON a.artist_id = p.artist_id
SET p.museum_id = @m_national_gallery
WHERE TRIM(p.title) = 'Sunflowers' AND a.artist_name = 'Vincent van Gogh'
  AND @m_national_gallery IS NOT NULL;

UPDATE paintings p JOIN artists a ON a.artist_id = p.artist_id
SET p.museum_id = @m_national_gallery
WHERE TRIM(p.title) IN ('The Mystical Nativity', 'Mystical Nativity', 'Mystic Nativity')
  AND a.artist_name = 'Sandro Botticelli'
  AND @m_national_gallery IS NOT NULL;

UPDATE paintings p JOIN artists a ON a.artist_id = p.artist_id
SET p.museum_id = @m_oslo
WHERE TRIM(p.title) = 'The Scream' AND a.artist_name = 'Edvard Munch'
  AND @m_oslo IS NOT NULL;

UPDATE paintings p JOIN artists a ON a.artist_id = p.artist_id
SET p.museum_id = @m_mauritshuis
WHERE TRIM(p.title) = 'Girl with a Pearl Earring' AND a.artist_name = 'Johannes Vermeer'
  AND @m_mauritshuis IS NOT NULL;

COMMIT;

-- ---------------------------------------------------------------------
-- 3. Verification (read-only): every painting with its museum
-- ---------------------------------------------------------------------
SELECT p.painting_id, p.title, a.artist_name,
       COALESCE(m.museum_name, 'Not specified') AS museum,
       m.city, m.country
FROM paintings p
LEFT JOIN artists a ON a.artist_id = p.artist_id
LEFT JOIN museums m ON m.museum_id = p.museum_id
ORDER BY p.painting_id;

-- ---------------------------------------------------------------------
-- 4. Check (read-only): museum records still pointing to one of the six
--    removed default images. This should return NO rows. If it returns a
--    row, open that museum in Admin > Manage Museums and upload an image.
-- ---------------------------------------------------------------------
SELECT museum_id, museum_name, image AS missing_image
FROM museums
WHERE image IN ('images/museums/belvedere.jpg', 'images/museums/louvre.jpg',
                'images/museums/mauritshuis.jpg', 'images/museums/moma.jpg',
                'images/museums/national_museum_oslo.jpg',
                'images/museums/national_museum_warsaw.jpg');
