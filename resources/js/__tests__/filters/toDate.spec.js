import { toDate } from '../../filters';

describe('toDate', () => {
    it('converts dates to dd/mm/yyyy format', () => {
        expect(toDate('2018/09/03 00:00:00')).toEqual('03/09/2018');
    });

    it('converts dates form Y-m-d h:i:s to d/m/Y format', () => {
        expect(toDate('2018-09-03 00:00:00')).toEqual('03/09/2018');
    });
});
