## Про репозиторий

Небольшой набросок обертки для работы с SOAP запросами.

## Подключение

Подключите index.php файл в проект.

```
require __DIR__ . '/index.php';
```

Перейти в директорию, где находится файл **index.php** и запустить команду. Composer должен быть установлен заранее.

```
composer update
```

## Базовое использование 

Сделать запрос:

```
try {
    $response = \GS\Lib\Requests\SOAP\SOAPRequest::store()
        ->call('GetListClinic')
        ->getResponseAsArray();

    var_dump($response);

} catch (SoapFault $e) {
    var_dump(sprintf('SOAP ERROR: %s', $e->getMessage()));
} catch (Exception $e) {
    var_dump(sprintf('REQUEST ERROR: %s', $e->getMessage()));
}
```

Получить SoapClient для кастомного запроса:

```
try {
    $client = \GS\Lib\Requests\SOAP\SOAPRequest::store()->getRequest();

    var_dump($client);

} catch (SoapFault $e) {
    var_dump(sprintf('SOAP ERROR: %s', $e->getMessage()));
} catch (Exception $e) {
    var_dump(sprintf('REQUEST ERROR: %s', $e->getMessage()));
}
```

Метод **store** принимает так же массив для создания кастомного SOAP соединения с сервером

## Проблемы

Не решена проблема с SSL сертификатом. Сейчас этим при тестах было пренебрежено. Для production среды эту проблему нужно решить.

