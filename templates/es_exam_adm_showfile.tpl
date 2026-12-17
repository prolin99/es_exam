<{* 後台評分用的作品預覽視窗 *}>
<link rel="stylesheet" href="<{$xoops_url}>/modules/tadtools/bootstrap<{$bootstrap|default:5}>/css/bootstrap.min.css">
<link rel="stylesheet" href="<{$xoops_url}>/modules/tadtools/jquery/themes/base/jquery-ui.css">
<link rel="stylesheet" href="<{$xoops_url}>/modules/tadtools/css/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="../css/star-rating.css" media="all">
<link rel="stylesheet" href="../js/krajee-svg/theme.css" media="all">
<link rel="stylesheet" href="../css/module.css" media="all">

<script src="<{$xoops_url}>/modules/tadtools/jquery/ui/jquery-ui.js"></script>
<script src="../js/star-rating.js"></script>
<script src="../js/krajee-svg/theme.js"></script>

<div class="container-fluid mod-esexam-viewer <{if $old_file|default:0}>bg-danger-subtle<{/if}>">
  <div class="alert <{if $old_file|default:0}>alert-danger<{else}>alert-success<{/if}> py-2 px-3 mb-3"
       role="region"
       aria-label="作品評分工具列">
    <div class="row g-2 align-items-center">
      <div class="col-auto">
        <span class="fw-semibold">
          <{$all.sit_id|default:''}>號 <{$all.author|default:''}>
        </span>
        <span class="small text-muted ms-1">IP:..<{$all.up_ip|default:''|substr:-5}></span>
        <{if $old_file|default:0}>
          <span class="badge bg-danger text-white ms-1">舊檔</span>
        <{/if}>
      </div>

      <div class="col-md-3">
        <label for="comment_<{$all.asfsn}>" class="esexam-sr-only">評語</label>
        <input class="form-control form-control-sm comment"
               type="text"
               name="comment[<{$all.asfsn}>]"
               id="comment_<{$all.asfsn}>"
               data-ref="<{$all.asfsn}>"
               value="<{$all.comment|default:''|escape}>"
               placeholder="評語"
               aria-label="教師評語">
      </div>

      <div class="col-auto">
        <input type="text"
               class="fa-rating"
               value="<{$all.score_star|default:0}>"
               data-size="xs"
               data-min="0"
               data-max="5"
               data-show-clear="false"
               data-show-caption="true"
               data-ref="<{$all.asfsn}>"
               aria-label="星等評分">
      </div>

      <div class="col-auto d-flex align-items-center gap-2">
        <label for="score_<{$all.asfsn}>" class="col-form-label col-form-label-sm fw-semibold mb-0">成績</label>
        <input type="number"
               min="0"
               max="100"
               step="1"
               style="width: 5.5rem;"
               class="form-control form-control-sm score"
               name="score[<{$all.asfsn}>]"
               id="score_<{$all.asfsn}>"
               data-ref="<{$all.asfsn}>"
               value="<{if $all.score|default:0}><{$all.score}><{/if}>"
               placeholder="0-100"
               aria-label="整數成績，按 Enter 或 PageDown 切換下一位，按 PageUp 切換上一位"
               title="整數成績（Enter/PageDown 下一位，PageUp 上一位）">
      </div>

      <div class="col-auto ms-auto small" id="ajax_status" role="status" aria-live="polite"></div>
    </div>
  </div>

  <{if $file_mode|default:'' == 'picture'}>
    <div class="row">
      <div class="col-12 text-center">
        <img class="img-fluid" src="<{$file}>" alt="<{$all.sit_id|default:''}>號 <{$all.author|default:''|escape}> 作品圖片">
      </div>
      <{if $all.memo_plain|default:''}>
        <div class="col-12 text-center mt-3">
          <span title="<{$all.memo_plain|escape}>"><{$all.memo_plain|truncate:40}></span>
        </div>
      <{/if}>
    </div>
  <{/if}>

  <{if $file_mode|default:'' == 'google'}>
    <div class="row">
      <div class="col-12 text-center">
        <div class="esexam-ratio-16x9">
          <iframe src="https://docs.google.com/gview?url=<{$file_url|escape:'url'}>&amp;embedded=true"
                  title="Google 雲端檔案預覽"></iframe>
        </div>
        <p class="mt-2">
          <a href="<{$file}>" class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener noreferrer">
            如果無法查看，請點此開啟原始檔（另開新視窗）
          </a>
        </p>
        <{if $all.memo_plain|default:''}>
          <div class="mt-2">
            <span title="<{$all.memo_plain|escape}>"><{$all.memo_plain|truncate:40}></span>
          </div>
        <{/if}>
      </div>
    </div>
  <{/if}>

  <{if $file_mode|default:'' == 'youtube'}>
    <div class="row">
      <div class="col-12 text-center">
        <div class="esexam-ratio-16x9 mx-auto" style="max-width: 720px;">
          <iframe src="https://www.youtube.com/embed/<{$all.project_id}>"
                  title="YouTube 學生作品影片 <{$all.project_id|escape}>"
                  allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                  allowfullscreen></iframe>
        </div>
        <{if $all.memo_plain|default:''}>
          <div class="mt-3">
            <span title="<{$all.memo_plain|escape}>"><{$all.memo_plain|truncate:40}></span>
          </div>
        <{/if}>
      </div>
    </div>
  <{/if}>

  <{if $file_mode|default:'' == 'tinkercad'}>
    <div class="row">
      <div class="col-12 text-center">
        <iframe width="725"
                height="453"
                style="max-width:100%; border:0;"
                title="Tinkercad 3D 學生作品 <{$all.project_id|escape}>"
                src="https://www.tinkercad.com/embed/<{$all.project_id}>?editbtn=1"></iframe>
        <{if $all.memo_plain|default:''}>
          <div class="mt-3">
            <span title="<{$all.memo_plain|escape}>"><{$all.memo_plain|truncate:40}></span>
          </div>
        <{/if}>
      </div>
    </div>
  <{/if}>

  <{if $file_mode|default:'' == 'scratchWeb'}>
    <div class="row">
      <div class="col-12 text-center">
        <p>
          Scratch 線上作品展示：
          <a href="https://scratch.mit.edu/projects/<{$all.project_id}>/" target="_blank" rel="noopener noreferrer">原站展示（另開新視窗）</a>
        </p>
        <iframe allowfullscreen
                height="536"
                width="658"
                style="max-width:100%; border:0;"
                title="Scratch 線上作品 <{$all.project_id|escape}>"
                src="https://scratch.mit.edu/projects/<{$all.project_id}>/embed/"></iframe>
        <{if $all.memo_plain|default:''}>
          <div class="mt-2">
            <span title="<{$all.memo_plain|escape}>"><{$all.memo_plain|truncate:40}></span>
          </div>
        <{/if}>
      </div>
    </div>
  <{/if}>

  <{if $file_mode|default:'' == 'scratch3'}>
    <div class="row">
      <div class="col-12 text-center">
        <iframe allowfullscreen
                height="536"
                width="725"
                style="max-width:100%; border:0;"
                title="Scratch 作品播放器"
                src="../play_scratch.php?asfsn=<{$all.asfsn}>"></iframe>
        <p class="mt-2">
          <a href="<{$file}>" class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener noreferrer">
            下載原始檔案（另開新視窗）
          </a>
        </p>
        <{if $all.memo_plain|default:''}>
          <div class="mt-2">
            <span title="<{$all.memo_plain|escape}>"><{$all.memo_plain|truncate:40}></span>
          </div>
        <{/if}>
      </div>
    </div>
  <{/if}>

  <{if $file_mode|default:'' == 'flash'}>
    <div class="row">
      <div class="col-12 text-center">
        <{if $all.memo_plain|default:''}>
          <div id="flashContentdoc" class="mb-2">
            <span title="<{$all.memo_plain|escape}>"><{$all.memo_plain|truncate:40}></span>
          </div>
        <{/if}>
        <div class="alert alert-warning">
          現代瀏覽器已停止支援 Flash 播放器，請直接
          <a href="<{$file}>" target="_blank" rel="noopener noreferrer">下載檔案（另開新視窗）</a>。
        </div>
      </div>
    </div>
  <{/if}>

  <{if $file_mode|default:'' == 'pdf'}>
    <div class="row">
      <div class="col-12 text-center">
        <div id="pdfContent" class="mb-2">
          <a href="<{$file}>" class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener noreferrer">
            下載 PDF 檔案（另開新視窗）
          </a>
          <{if $all.memo_plain|default:''}>
            <div class="mt-2">
              <span title="<{$all.memo_plain|escape}>"><{$all.memo_plain|truncate:40}></span>
            </div>
          <{/if}>
        </div>
        <div class="esexam-ratio-16x9">
          <object data="<{$file}>" type="application/pdf" title="PDF 學生作品預覽">
            <p>
              您的瀏覽器不支援內嵌檢視 PDF，請直接
              <a href="<{$file}>" target="_blank" rel="noopener noreferrer">下載 PDF 檔案（另開新視窗）</a>。
            </p>
          </object>
        </div>
      </div>
    </div>
  <{/if}>
</div>

<script>
  var ES_EXAM_TOKEN = "<{$es_exam_token|default:''|escape:'javascript'}>";
  var ES_BASE_SCORE = parseInt("<{$base_score|default:70}>", 10);

  function showViewerStatus(type, message) {
    var cls = type === 'error' ? 'text-danger fw-bold' : 'text-success fw-bold';
    $('#ajax_status').html('<span class="' + cls + '">' + $('<div>').text(message).html() + '</span>');
  }

  function save_score(doMode, tid, sdata, callback) {
    $.ajax({
      url: 'ajax_score_exam_data.php',
      type: 'POST',
      dataType: 'json',
      data: {
        do: doMode,
        id: tid,
        setdata: sdata,
        XOOPS_TOKEN_REQUEST: ES_EXAM_TOKEN
      }
    })
    .done(function (res) {
      if (res && res.status === 'ok') {
        showViewerStatus('ok', res.message);
        if (typeof callback === 'function') {
          callback(true);
        }
      } else {
        showViewerStatus('error', (res && res.message) ? res.message : '儲存失敗');
        if (typeof callback === 'function') {
          callback(false);
        }
      }
    })
    .fail(function (xhr) {
      var msg = '連線失敗';
      if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
        msg = xhr.responseJSON.message;
      }
      showViewerStatus('error', msg);
      if (typeof callback === 'function') {
        callback(false);
      }
    });
  }

  $(function () {
    $('.fa-rating').rating({
      hoverOnClear: false,
      step: 0.5,
      clearCaption: '未評',
      starCaptions: function (val) {
        return val;
      }
    });

    $('.score, .comment').on('focus', function () {
      $(this).select();
    });

    function validateAndSaveScore($el, afterSave) {
      var v_id = $el.data('ref');
      var get_score = $.trim($el.val());
      if (get_score !== '') {
        var num = Number(get_score);
        if (!Number.isFinite(num) || num > 100 || num < 0 || Math.floor(num) !== num) {
          showViewerStatus('error', '請輸入 0 到 100 的整數！');
          $el.val('').focus();
          return;
        }
        if (num < ES_BASE_SCORE) {
          showViewerStatus('error', '提醒：分數低於基本分 ' + ES_BASE_SCORE);
        }
      }
      save_score('score', v_id, get_score, afterSave);
    }

    $('.score').on('keydown', function (event) {
      // PageDown (34) 或 Enter (13) 存檔後切換下一位
      if (event.which === 34 || event.which === 13) {
        event.preventDefault();
        validateAndSaveScore($(this), function (ok) {
          if (ok && parent && parent.$ && parent.$.fancybox) {
            parent.$.fancybox.next();
          }
        });
      }
      // PageUp (33) 存檔後切換上一位
      if (event.which === 33) {
        event.preventDefault();
        validateAndSaveScore($(this), function (ok) {
          if (ok && parent && parent.$ && parent.$.fancybox) {
            parent.$.fancybox.prev();
          }
        });
      }
    }).on('change', function () {
      validateAndSaveScore($(this));
    });

    $('.comment').on('change', function () {
      var v_id = $(this).data('ref');
      save_score('comment', v_id, $(this).val());
    });

    $('.fa-rating').on('change', function () {
      var v_id = $(this).data('ref');
      var rate_score = (100 - ES_BASE_SCORE) / 5;
      var get_score = Math.round(ES_BASE_SCORE + Number($(this).val()) * rate_score);
      $('#score_' + v_id).val(get_score);
      save_score('score', v_id, get_score);
    });
  });
</script>
