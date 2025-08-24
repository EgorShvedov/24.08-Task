<?
// Подключаем пролог ядра Bitrix (инициализация системы, подключение модулей)
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

// Устанавливаем заголовок страницы
$APPLICATION->SetTitle("AJAX");

// Подключаем ядро JS Bitrix с модулем ajax
CJSCore::Init(array('ajax'));

// Уникальный идентификатор AJAX-запроса
$sidAjax = 'testAjax';

// Проверяем, был ли отправлен AJAX-запрос с нашим идентификатором
if (isset($_REQUEST['ajax_form']) && $_REQUEST['ajax_form'] == $sidAjax) {
    // Сбрасываем буфер вывода (чтобы вернуть только ответ, без шаблона сайта)
    $GLOBALS['APPLICATION']->RestartBuffer();

    // Возвращаем JSON-ответ в формате, который понимает Bitrix
    echo CUtil::PhpToJSObject(array(
        'RESULT' => 'HELLO', // Данные, которые вернутся в JS
        'ERROR' => ''        // Ошибки (пусто, если всё хорошо)
    ));

    // Завершаем выполнение скрипта (дальше HTML не отдается)
    die();
}
?>

<!-- Блок для отображения результата AJAX -->
<div class="group">
    <div id="block"></div>
    <div id="process">wait ... </div>
</div>

<script>
    // Включаем отладку BX.debug()
    window.BXDEBUG = true;

    /**
     * Функция запуска AJAX-загрузки
     */
    function DEMOLoad(){
        // Скрываем блок с результатом
        BX.hide(BX("block"));
        // Показываем индикатор процесса
        BX.show(BX("process"));

        // Отправляем AJAX-запрос (ожидаем JSON-ответ)
        BX.ajax.loadJSON(
            '<?=$APPLICATION->GetCurPage()?>?ajax_form=<?=$sidAjax?>', // текущая страница + параметр
            DEMOResponse // callback-функция обработки ответа
        );
    }

    /**
     * Функция обработки ответа AJAX
     * @param data объект с данными, полученными от сервера
     */
    function DEMOResponse(data){
        // Выводим данные в консоль для отладки
        BX.debug('AJAX-DEMOResponse ', data);

        // Записываем результат в блок
        BX("block").innerHTML = data.RESULT;

        // Показываем блок с результатом
        BX.show(BX("block"));
        // Скрываем индикатор загрузки
        BX.hide(BX("process"));

        // Генерируем кастомное событие (может использоваться в других частях кода)
        BX.onCustomEvent(
            BX(BX("block")),
            'DEMOUpdate'
        );
    }

    // Код выполняется после загрузки DOM
    BX.ready(function(){
        /*
        // Пример подписки на пользовательское событие DEMOUpdate
        BX.addCustomEvent(BX("block"), 'DEMOUpdate', function(){
            // Перезагружаем страницу при срабатывании события
            window.location.href = window.location.href;
        });
        */

        // Скрываем оба блока при загрузке страницы
        BX.hide(BX("block"));
        BX.hide(BX("process"));

        // Делегируем обработчик клика для элементов с классом css_ajax
        BX.bindDelegate(
            document.body,       // область действия
            'click',             // событие
            {className: 'css_ajax'}, // селектор (по классу)
            function(e){
                if (!e) e = window.event;
                
                // Запускаем AJAX-загрузку
                DEMOLoad();
                
                // Отменяем стандартное действие браузера
                return BX.PreventDefault(e);
            }
        );
    });
</script>

<!-- Кнопка для запуска AJAX -->
<div class="css_ajax">click Me</div>

<?
// Подключаем эпилог ядра Bitrix (закрытие страницы, подключение служебных частей)
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>