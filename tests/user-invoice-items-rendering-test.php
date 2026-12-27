<?php
/*
 * Run with: php tests/user-invoice-items-rendering-test.php
 * Offline regression test for user invoice item table rendering; no database or web server is required.
 */

$_SERVER['PHP_SELF'] = '/tests/user-invoice-items-rendering-test.php';
require_once __DIR__ . '/../app/common/includes/layout.php';

$sourcePath = __DIR__ . '/../app/users/bill-invoice-show.php';
$source = file_get_contents($sourcePath);
if ($source === false) {
    throw new RuntimeException('Unable to read user invoice page source.');
}

$pattern = '/foreach\s*\(\s*\$portalInvoice\[\'items\'\]\s+as\s+\$item\s*\)\s*\{\s*(\$row\s*=\s*array\s*\(.*?\);)\s*\/\/ print table row\s*print_table_row\(\$row\);/s';
if (!preg_match($pattern, $source, $matches)) {
    throw new RuntimeException('Unable to find the user invoice item rendering path.');
}

function invoice_item_row_for_test(array $item, string $rowAssignment): array {
    $row = array();
    eval($rowAssignment);
    return $row;
}

$fixtureItems = array(
    array(
        'planName' => 'Starter <Plan>',
        'tax_amount' => '0.00',
        'amount' => '9.99',
        'notes' => 'Quoted "double" and \'single\'',
    ),
    array(
        'planName' => 'Plain Plan',
        'tax_amount' => null,
        'amount' => '',
        'notes' => null,
    ),
);

function render_invoice_item_rows_for_test(array $items, string $rowAssignment): string {
    ob_start();
    foreach ($items as $item) {
        print_table_row(invoice_item_row_for_test($item, $rowAssignment));
    }
    return ob_get_clean();
}

function assert_contains(string $needle, string $haystack, string $message): void {
    if (strpos($haystack, $needle) === false) {
        throw new RuntimeException($message);
    }
}

function assert_not_contains(string $needle, string $haystack, string $message): void {
    if (strpos($haystack, $needle) !== false) {
        throw new RuntimeException($message);
    }
}

function assert_same($expected, $actual, string $message): void {
    if ($expected !== $actual) {
        throw new RuntimeException($message . sprintf(' Expected %s, got %s.', var_export($expected, true), var_export($actual, true)));
    }
}

$output = render_invoice_item_rows_for_test($fixtureItems, $matches[1]);

assert_contains('<td>Starter &lt;Plan&gt;</td>', $output, 'Plan text must be entity-escaped.');
assert_not_contains('<td>Starter <Plan></td>', $output, 'Plan text must not render raw tags.');
assert_contains('<td>Quoted &quot;double&quot; and &#039;single&#039;</td>', $output, 'Notes must escape double and single quotes.');
assert_not_contains('<td>Quoted "double" and \'single\'</td>', $output, 'Notes must not render raw quote characters.');
assert_contains('<td>Plain Plan</td>', $output, 'Plain text should remain visible.');
assert_contains('<td></td><td></td><td></td>', $output, 'Null and empty item fields should render as empty cells.');

preg_match_all('/<tr>(.*?)<\/tr>/s', $output, $rows);
assert_same(2, count($rows[1]), 'Expected two rendered item rows.');

$firstCells = array();
preg_match_all('/<td>(.*?)<\/td>/s', $rows[1][0], $firstCells);
assert_same(array('Starter &lt;Plan&gt;', '0.00', '9.99', 'Quoted &quot;double&quot; and &#039;single&#039;'), $firstCells[1], 'Item columns must remain ordered as plan, tax, amount, notes.');
assert_same(4, count($firstCells[1]), 'Item rows must render exactly four columns.');

$secondCells = array();
preg_match_all('/<td>(.*?)<\/td>/s', $rows[1][1], $secondCells);
assert_same(array('Plain Plan', '', '', ''), $secondCells[1], 'Null or empty item fields must render as empty table cells.');
assert_same(4, count($secondCells[1]), 'Rows with empty values must still render exactly four columns.');

echo "User invoice item rendering tests passed.\n";
