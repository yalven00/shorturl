<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

$this->title = 'Сервис коротких ссылок + QR';
?>

<div class="site-index">
    <div class="jumbotron text-center bg-light p-5 mb-4 rounded">
        <h1 class="display-4">Сервис коротких ссылок + QR</h1>
        <p class="lead">Вставьте длинную ссылку и получите короткую + QR-код</p>
    </div>

    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-body">
                    <?php $form = ActiveForm::begin([
                        'id' => 'url-form',
                        'options' => ['class' => 'form-inline justify-content-center']
                    ]) ?>
                        <div class="input-group mb-3 w-100">
                            <?= $form->field($model, 'url', [
                                'template' => '{input}',
                                'options' => ['class' => 'flex-grow-1']
                            ])->textInput([
                                'placeholder' => 'https://example.com/very/long/url/that/needs/shortening...',
                                'class' => 'form-control form-control-lg'
                            ]) ?>
                            <div class="input-group-append">
                                <?= Html::submitButton('Сократить', [
                                    'class' => 'btn btn-primary btn-lg',
                                    'id' => 'submit-btn'
                                ]) ?>
                            </div>
                        </div>
                    <?php ActiveForm::end() ?>
                </div>
            </div>
        </div>
    </div>

    <div id="result" style="margin-top: 30px; display: none;">
        <div class="alert alert-danger" id="error-message" style="display: none;"></div>
        
        <div id="success-result" style="display: none;">
            <div class="row">
                <div class="col-md-6 offset-md-3">
                    <div class="card text-center">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Ссылка успешно создана!</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <p class="mb-1">Короткая ссылка:</p>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="short-link-input" readonly>
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary copy-btn" type="button" data-clipboard-target="#short-link-input">
                                            <i class="glyphicon glyphicon-copy"></i> Копировать
                                        </button>
                                    </div>
                                </div>
                                <small class="text-muted">
                                    <a href="#" id="short-link" target="_blank">Открыть в новой вкладке</a>
                                </small>
                            </div>
                            
                            <hr>
                            
                            <div class="mb-3">
                                <p class="mb-2">QR-код для перехода:</p>
                                <div id="qr-code" class="text-center"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$ajaxUrl = Url::to(['site/create']);
$script = <<< JS
$('#url-form').on('beforeSubmit', function(e) {
    e.preventDefault();
    
    var btn = $('#submit-btn');
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Проверка...');
    
    $.ajax({
        url: '$ajaxUrl',
        type: 'post',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(data) {
            $('#result').show();
            if (data.success) {
                $('#error-message').hide();
                $('#success-result').show();
                $('#short-link-input').val(data.short_url);
                $('#short-link').attr('href', data.short_url).text(data.short_url);
                $('#qr-code').html('<img src="data:image/png;base64,' + data.qr + '" alt="QR Code" class="img-fluid" style="max-width: 250px;">');
            } else {
                $('#success-result').hide();
                var errors = [];
                $.each(data.errors, function(key, value) {
                    errors.push(value);
                });
                $('#error-message').show().html(errors.join('<br>'));
            }
        },
        error: function() {
            $('#result').show();
            $('#success-result').hide();
            $('#error-message').show().html('Произошла ошибка при обработке запроса');
        },
        complete: function() {
            btn.prop('disabled', false).html('Сократить');
        }
    });
    return false;
});


$(document).on('click', '.copy-btn', function() {
    var input = $($(this).data('clipboard-target'));
    input.select();
    document.execCommand('copy');
    
    var btn = $(this);
    btn.html('Скопировано!');
    setTimeout(function() {
        btn.html('<i class="glyphicon glyphicon-copy"></i> Копировать');
    }, 2000);
});
JS;
$this->registerJs($script);