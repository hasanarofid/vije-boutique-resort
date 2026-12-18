const isoDate = (date) => date.toISOString().slice(0, 10);

export function bookingDays(today, offset) {
    const [year, month] = today.split('-').map(Number);
    const first = new Date(Date.UTC(year, month - 1 + offset, 1));
    const blanks = (first.getUTCDay() + 6) % 7;
    const count = new Date(Date.UTC(first.getUTCFullYear(), first.getUTCMonth() + 1, 0)).getUTCDate();

    return [...Array(blanks).fill(''), ...Array.from({ length: count }, (_, i) =>
        isoDate(new Date(Date.UTC(first.getUTCFullYear(), first.getUTCMonth(), i + 1))),
    )];
}

export function nextBookingDay(day) {
    const date = new Date(day);
    date.setUTCDate(date.getUTCDate() + 1);
    return isoDate(date);
}

export function validStay(checkIn, checkOut, today) {
    const isDate = (day) => /^\d{4}-\d{2}-\d{2}$/.test(day) && !Number.isNaN(Date.parse(day)) && isoDate(new Date(day)) === day;

    return isDate(checkIn) && isDate(checkOut) && checkIn >= today && checkOut > checkIn;
}