// Run with: node --test tests/booking-dates.test.mjs
import assert from 'node:assert/strict';
import { bookingDays, nextBookingDay, validStay } from '../resources/js/utils/bookingDates.js';

const today = '2026-12-18';
assert.equal(bookingDays(today, 1).find(Boolean), '2027-01-01');
assert.equal(bookingDays(today, 1).indexOf('2027-01-01'), 4);
assert.equal(bookingDays('2028-02-01', 0).at(-1), '2028-02-29');
assert.equal(nextBookingDay('2026-12-31'), '2027-01-01');
assert.equal(validStay(today, '2026-12-19', today), true);
assert.equal(validStay(today, today, today), false);
assert.equal(validStay('2026-12-17', '2026-12-19', today), false);
assert.equal(validStay(today, '2027-02-30', today), false);
assert.equal(validStay(today, '', today), false);