-- Behind the Canvas — Museum management migration
--
-- Adds an optional image column to the existing `museums` table so that
-- museums created from the Admin dashboard can have a card image on the
-- Locations page (same pattern as `artists`.`image`).
--
-- This change is additive only:
--   * no existing table, column, key or foreign key is modified or removed
--   * no rows are inserted, updated or deleted
--
-- Run once on the `behindthecanvas` database (e.g. phpMyAdmin > SQL tab).

ALTER TABLE `museums`
  ADD COLUMN `image` varchar(255) DEFAULT NULL AFTER `country`;
