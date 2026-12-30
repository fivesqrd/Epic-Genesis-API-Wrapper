<?php
require dirname(__DIR__) . '/vendor/autoload.php';

// Exercise the same event link and authenticated GET used by Switch, offline.
$event = Genesis_Factory::createResource(new SimpleXMLElement(
    '<Event><Id>23</Id><Resource>receipt</Resource>' .
    '<Link rel="receipt" href="https://genesis.example/api/internal/v1/receipt/42"/></Event>'
));
$http = new Zend_Http_Client();
$adapter = new Zend_Http_Client_Adapter_Test();
$http->setAdapter($adapter);
Zend_Rest_Client::setHttpClient($http);
$adapter->setResponse("HTTP/1.1 200 OK\r\nContent-Type: application/xml\r\n\r\n" .
    '<Receipt><Id>42</Id><Account>00123</Account><Amount>5.00</Amount></Receipt>');
$client = new Genesis_Client('test', 'fixture');
$receipt = $client->get($event->getLink());
if ($event->getId() !== 23 || $receipt->getId() !== 42 || $receipt->getAccount() !== '00123'
    || $receipt->getAmount() !== '5.00' || !str_contains($http->getLastRequest(), 'GET /api/internal/v1/receipt/42 ')
    || !str_contains($http->getLastRequest(), 'Authorization: Basic ' . base64_encode('test:fixture'))) {
    throw new RuntimeException('Linked receipt request or XML values changed');
}

$procurement = Genesis_Factory::createResource(new SimpleXMLElement(
    '<Procurement><Link rel="self" href="procurement/2"/><Link rel="supplier" href="supplier/7"/></Procurement>'
));
if ($procurement->getLink('supplier', 'href') !== 'supplier/7') {
    throw new RuntimeException('Incorrect supplier link');
}
