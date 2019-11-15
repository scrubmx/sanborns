import MessageBag from '../../support/MessageBag';

describe('MessageBag', () => {
    it('has a method to check if the bag is empty', () => {
        let empty = new MessageBag();
        expect(empty.isEmpty()).toBeTruthy();

        let notEmpty = new MessageBag({ email: ['The email field is invalid'] });
        expect(notEmpty.isEmpty()).toBeFalsy();
    });

    it('has a method to add a message by key and string value', () => {
        let bag = new MessageBag();

        bag.add('card.number', 'Esta tarjeta no es válida');

        expect(bag.first('card.number')).toBe('Esta tarjeta no es válida');
        // assert.deepEqual({ 'card.number': ['Esta tarjeta no es válida'] }, bag.all());
    });

    it('has a method to add a message by key and array value', () => {
        let bag = new MessageBag();

        bag.add('email', ['El campo de correo es requerido', 'El correo debe ser una dirección valida']);

        expect(bag.first('email')).toBe('El campo de correo es requerido');
    });

    it('has a method to get a message by key', () => {
        let bag = new MessageBag({ email: ['The email field is invalid'] });

        expect(bag.first('email')).toBe('The email field is invalid');
    });

    it('has a method to check if a given key exists in the bag', () => {
        let bag = new MessageBag();

        expect(bag.has('email')).toBeFalsy();

        bag = new MessageBag({ email: ['The email field is invalid'] });

        expect(bag.has('email')).toBeTruthy();
    });

    it('has a method to remove a message by key', () => {
        let bag = new MessageBag({ email: ['The email field is invalid'] });

        expect(bag.has('email')).toBeTruthy();

        bag.pull('email');

        expect(bag.has('email')).toBeFalsy();
    });
});
