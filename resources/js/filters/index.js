import moment from 'moment'

/**
 * Convert timestamps to the date format: DD/MM/YYYY
 *
 * @param  {String}  date
 * @param  {String}  format
 * @return {String}
 */
export function toDate(date, format = 'DD[/]MM[/]YYYY') {
    return moment(date, 'YYYY-MM-DD').format(format);
}

/**
 * Convert amount to cents by default and give money format to the total.
 *
 * @param  {Number|String}  amount
 * @param  {Boolean}  cents
 * @return {String}
 */
export function toMoney (amount, cents = true) {
    let total = cents ? amount / 100 : amount;

    return '$ ' + Number(total).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,') + ' MXN';
}
