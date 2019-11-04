import { toDate } from '../../filters';

describe('toDate', () => {
    it('converts dates to dd/mm/yyyy format', () => {
        expect(toDate('2018/09/03 00:00:00')).toEqual('03/09/2018');
    });
});
