import { toMoney } from '../../filters';

describe('toMoney', () => {
    it('converts an amount in cents to money format', () => {
        expect(toMoney(100)).toEqual('$ 1.00 MXN');
    });

    it('converts a from a string to money format', () => {
        expect(toMoney('1000')).toEqual('$ 10.00 MXN');
    });

    it('converts an amount not in cents to money format', () => {
        expect(toMoney(100, false)).toEqual('$ 100.00 MXN');
    });

    it('uses commas to separate thousands', () => {
        expect(toMoney(1000000)).toEqual('$ 10,000.00 MXN');
    });

    it('can handle large amounts', () => {
        expect(toMoney(10000000000)).toEqual('$ 100,000,000.00 MXN');
    });
});
