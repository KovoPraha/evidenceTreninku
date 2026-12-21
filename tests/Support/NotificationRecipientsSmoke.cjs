const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const test = require('node:test');
const vm = require('node:vm');

test('selected recipients keep literal names, canonical IDs and no duplicates', () => {
    const source = fs.readFileSync(path.join(__dirname, '../../oznameni.php'), 'utf8');
    const start = source.indexOf('function selectedIds()');
    const end = source.indexOf('function clearList()', start);
    assert.ok(start >= 0 && end > start);
    function element(tag) {
        return {
            tag, children: [], dataset: {},
            appendChild(child) { this.children.push(child); },
            setAttribute(key, value) { this[key] = value; },
            getAttribute(key) { return key === 'data-id' ? this.dataset.id : this[key]; },
            set innerHTML(_) { assert.fail('Recipient must use text nodes'); },
        };
    }
    const chips = element('div');
    chips.querySelectorAll = () => chips.children;
    const context = {
        chips,
        document: {createElement: element, createTextNode: text => ({text})},
    };
    vm.runInNewContext(source.slice(start, end), context);
    const label = 'A & B <test>';
    context.addChip('12', label);
    for (const id of [12, '012', 0, 'abc', -1, 1.5, Number.MAX_SAFE_INTEGER + 1]) {
        context.addChip(id, 'Ignored');
    }
    assert.equal(chips.children.length, 1);
    const [name, button, hidden] = chips.children[0].children;
    assert.equal(name.text, label);
    assert.equal(button.type, 'button');
    assert.equal(button['aria-label'], 'Odebrat sportovce ' + label);
    assert.equal(hidden.type, 'hidden');
    assert.equal(hidden.name, 'target_sportovci[]');
    assert.equal(hidden.value, '12');
});
