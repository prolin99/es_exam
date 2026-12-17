<link rel="stylesheet" href="<{$xoops_url}>/modules/tadtools/jquery/themes/base/jquery-ui.css">
<script src="<{$xoops_url}>/modules/tadtools/jquery/ui/jquery-ui.js"></script>

<link rel="stylesheet" href="<{$xoops_url}>/modules/tadtools/fancyBox/source/jquery.fancybox.css" type="text/css">
<script src="<{$xoops_url}>/modules/tadtools/fancyBox/lib/jquery.mousewheel.pack.js"></script>
<script src="<{$xoops_url}>/modules/tadtools/fancyBox/source/jquery.fancybox.js"></script>

<link rel="stylesheet" href="../css/star-rating.css" media="all" type="text/css">
<script src="../js/star-rating.js"></script>

<link href="../js/krajee-fas/theme.css" media="all" rel="stylesheet" type="text/css">
<script src="../js/krajee-fas/theme.js"></script>

<style>
  .fancybox-nav {
    width: 10%;
  }
</style>

<div class="container-fluid mod-esexam-admin">
  <{if $exam_list|default:false}>
    <div class="mod-page-header">
      <h1 class="mod-page-title">作業評分管理</h1>
    </div>

    <div class="mod-panel">
      <form method="get" action="score.php" class="row g-2 align-items-center">
        <div class="col-auto">
          <label for="score_assn_select" class="col-form-label fw-semibold">選擇作業主題</label>
        </div>
        <div class="col-md-6">
          <select id="score_assn_select" name="assn" class="form-select form-control" onchange="if(this.value){window.location.href='score.php?assn='+encodeURIComponent(this.value);}">
            <option value=""><{$smarty.const._MD_TADASSIGN_SELECT_ASSN}></option>
            <{foreach from=$exam_list item=exam_list_item}>
              <option value="<{$exam_list_item.assn}>" <{if $assn|default:0 == $exam_list_item.assn}>selected<{/if}>>
                <{$class_list_c[$exam_list_item.class_id]|default:$exam_list_item.class_id}> -- <{$exam_list_item.title}> (<{$exam_list_item.uid_name}>)
              </option>
            <{/foreach}>
          </select>
        </div>
        <div class="col-auto">
          <button type="submit" class="btn btn-outline-primary">切換</button>
        </div>
      </form>
    </div>
  <{/if}>

  <{if $assn|default:0}>
    <div class="mod-page-header">
      <h2 class="h4 mb-0 fw-bold text-primary">
        <{$class_list_c[$data.exam.class_id]|default:$data.exam.class_id}> <{$data.exam.title|default:''}>
      </h2>
      <div class="mod-header-actions">
        <{if ($data.exam.upload_mode|default:0 == 0) and ($data.count_exams|default:0 == 0)}>
          <button type="button"
                  onclick="emp_job(<{$assn}>);"
                  class="btn btn-danger btn-sm"
                  title="書面(外部)作品，不上傳不展示，僅在此輸入成績使用。">
            <i class="fa fa-file-text-o" aria-hidden="true"></i> 建立外部作品名單
          </button>
        <{/if}>
        <a class="btn btn-success btn-sm" href="export_score.php?op=class&amp;class=<{$data.exam.class_id}>">
          <i class="fa fa-file-excel-o" aria-hidden="true"></i> 本班學期成績
        </a>
        <a class="btn btn-success btn-sm" href="export_score.php?op=all">
          <i class="fa fa-download" aria-hidden="true"></i> 全部學期成績
        </a>
        <button class="btn btn-warning btn-sm" type="button" onclick="window.location.reload()">
          <i class="fa fa-refresh" aria-hidden="true"></i> 重整
        </button>
        <{if $data.exam.upload_mode|default:0}>
          <a href="../index.php?assn=<{$assn}>" class="btn btn-primary btn-sm">
            <i class="fa fa-upload" aria-hidden="true"></i> <{$smarty.const._MD_UPLOAD}>
          </a>
        <{/if}>
      </div>
    </div>

    <{if $data.exam.note|default:''}>
      <div class="alert alert-info" role="region" aria-label="作業說明">
        <{$data.exam.note}>
      </div>
    <{/if}>

    <div id="ajax_status" class="mod-status-banner" role="status" aria-live="polite"></div>

    <form id="delete_file_form" action="score.php" method="post" class="d-none">
      <input type="hidden" name="op" value="delete_tad_assignment_file">
      <input type="hidden" name="assn" value="<{$assn}>">
      <input type="hidden" name="asfsn" id="del_asfsn" value="">
      <input type="hidden" name="stud_id" id="del_stud_id" value="">
      <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$es_exam_token|default:''}>">
    </form>

    <form id="emp_job_form" action="score.php" method="post" class="d-none">
      <input type="hidden" name="op" value="emp_job">
      <input type="hidden" name="assn" value="<{$assn}>">
      <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$es_exam_token|default:''}>">
    </form>

    <div class="mod-table-wrap" tabindex="0" role="region" aria-label="學生作品評分表">
      <table class="table table-hover align-middle mod-table" id="tscore">
        <thead>
          <tr>
            <th scope="col">
              <a href="score.php?assn=<{$assn}>" class="text-decoration-underline" aria-label="依上傳時間排序" <{if ($order|default:'') != 'num_id'}>aria-current="true"<{/if}>>
                <{$smarty.const._MD_TADASSIGN_UP_TIME}> <i class="fa fa-sort" aria-hidden="true"></i>
              </a>
            </th>
            <th scope="col"><{$smarty.const._MD_TADASSIGN_FILENAME}></th>
            <th scope="col">
              <a href="score.php?assn=<{$assn}>&amp;order=num_id" class="text-decoration-underline" aria-label="依座號排序" <{if ($order|default:'') == 'num_id'}>aria-current="true"<{/if}>>
                座號 <i class="fa fa-sort" aria-hidden="true"></i>
              </a>
            </th>
            <th scope="col"><{$smarty.const._MD_TADASSIGN_AUTHOR}></th>
            <th scope="col">評分（星等啟始分 <{$base_score|default:70}>，未交 <{$score_lost|default:60}>）</th>
            <th scope="col">評語</th>
            <th scope="col"><{$smarty.const._TAD_FUNCTION}></th>
          </tr>
        </thead>
        <tbody>
          <{if $data.stud|default:false}>
            <{foreach from=$data.stud item=all}>
              <tr <{if $all.old_file|default:0}>class="table-danger"<{/if}>>
                <td class="text-nowrap">
                  <div><{$all.up_time}></div>
                  <div class="mod-meta-muted" title="<{$all.up_ip|escape}>">
                    IP:..<{$all.up_ip|substr:-5}>
                    <{if $all.old_file|default:0}>
                      <span class="badge bg-danger text-white ms-1">舊檔</span>
                    <{/if}>
                  </div>
                </td>
                <td style="word-break: break-word; overflow-wrap: anywhere;">
                  <{if $all.show_name|default:''}>
                    <div><{$all.show_name}></div>
                  <{else}>
                    <{if $data.ifram_show|default:0}>
                      <a href="show_file.php?assn=<{$all.assn}>&amp;stud_id=<{$all.stud_id}>&amp;asfsn=<{$all.asfsn}>&amp;sub_name=<{$all.sub_name}>&amp;score_bar=<{$all.score_bar}>&amp;gv=1&amp;old_file=<{$all.old_file}>"
                         class="assignment_fancy_<{$assn}>"
                         rel="group"
                         title="<{$all.sit_id}>.<{$all.author|escape}> (<{$all.up_time}>) <{$all.file_name|escape}>"
                         target="show"><{$all.file_name|truncate:25}></a>
                    <{else}>
                      <a href="<{$smarty.const._TAD_ASSIGNMENT_UPLOAD_URL}><{$all.assn}>/<{$all.asfsn}>.<{$all.sub_name}>"
                         class="assignment_fancy_<{$assn}>"
                         rel="group"
                         title="<{$all.sit_id}>.<{$all.author|escape}> (<{$all.up_time}>) <{$all.file_name|escape}>"
                         target="show"><{$all.file_name|truncate:25}></a>
                    <{/if}>
                  <{/if}>

                  <div id="memo_<{$all.asfsn}>" class="mt-1">
                    <{if $all.memo_plain|default:''}>
                      <button type="button"
                              class="btn btn-sm btn-outline-danger py-0 px-1 me-1 clean_memo"
                              data-ref="<{$all.asfsn}>"
                              aria-label="清除座號 <{$all.sit_id}> <{$all.author|escape}> 的作品說明文字"
                              title="清除說明文字">
                        <i class="fa fa-times" aria-hidden="true"></i>
                      </button>
                      <span class="mod-meta-muted" title="<{$all.memo_plain|escape}>"><{$all.memo_plain|truncate:20}></span>
                    <{/if}>
                  </div>
                </td>
                <td><{$all.sit_id}></td>
                <td>
                  <{$all.author}>
                  <{if $class_students[$all.sit_id].team_sitid_list_name|default:''}>
                    <div class="mod-meta-muted">組員：<{$class_students[$all.sit_id].team_sitid_list_rname}></div>
                  <{/if}>
                </td>
                <td>
                  <div class="d-flex flex-wrap align-items-center gap-2">
                    <div>
                      <input type="text"
                             class="form-control fa-rating rating-loading"
                             value="<{$all.score_star|default:0}>"
                             data-theme="krajee-fas"
                             data-size="xs"
                             data-min="0"
                             data-max="5"
                             data-show-clear="false"
                             data-show-caption="true"
                             data-ref="<{$all.asfsn}>"
                             aria-label="座號 <{$all.sit_id}> <{$all.author|escape}> 星等評分">
                    </div>
                    <div class="d-inline-flex align-items-center gap-1">
                      <input class="form-control form-control-sm esexam-score-input score"
                             type="number"
                             min="0"
                             max="100"
                             step="1"
                             name="score[<{$all.asfsn}>]"
                             id="score_<{$all.asfsn}>"
                             data-ref="<{$all.asfsn}>"
                             value="<{if $all.score|default:0}><{$all.score}><{/if}>"
                             aria-label="座號 <{$all.sit_id}> <{$all.author|escape}> 成績分數（0至100）"
                             title="整數成績（0至100）">
                      <span id="info_<{$all.asfsn}>"
                            class="text-warning"
                            title="分數低於基本分 <{$base_score|default:70}>"
                            aria-label="警告：分數低於基本分 <{$base_score|default:70}>"
                            <{if ($all.score|default:0 >= $base_score|default:70) or !($all.score|default:0)}>style="display:none"<{/if}>>
                        <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                      </span>
                    </div>
                  </div>
                </td>
                <td>
                  <input class="form-control form-control-sm comment"
                         type="text"
                         name="comment[<{$all.asfsn}>]"
                         id="comment_<{$all.asfsn}>"
                         data-ref="<{$all.asfsn}>"
                         value="<{$all.comment|default:''|escape}>"
                         aria-label="座號 <{$all.sit_id}> <{$all.author|escape}> 教師評語"
                         placeholder="輸入評語">
                </td>
                <td class="mod-actions-cell">
                  <button type="button"
                          onclick="delete_func(<{$all.asfsn}>, '<{$all.stud_id|escape:'javascript'}>');"
                          class="btn btn-sm btn-danger"
                          aria-label="刪除座號 <{$all.sit_id}> <{$all.author|escape}> 的作品">
                    <i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}>
                  </button>
                </td>
              </tr>
            <{/foreach}>
          <{else}>
            <tr>
              <td colspan="7" class="text-center py-4 mod-meta-muted">目前尚無學生繳交作品。</td>
            </tr>
          <{/if}>
        </tbody>
      </table>
    </div>

    <div class="mod-panel mt-4" role="region" aria-labelledby="adm_missing_heading">
      <h3 id="adm_missing_heading" class="h6 fw-bold mb-2">未上傳作業列表</h3>
      <ul class="esexam-missing-list">
        <{assign var="has_missing" value=0}>
        <{foreach from=$class_students key=sit item=stud}>
          <{if !($stud.in|default:0)}>
            <{assign var="has_missing" value=1}>
            <li class="esexam-missing-item">
              <span class="esexam-badge-sit"><{$sit}></span>
              <span><{$stud.name}></span>
            </li>
          <{/if}>
        <{/foreach}>
        <{if !$has_missing}>
          <li class="mod-meta-muted">全班皆已繳交！</li>
        <{/if}>
      </ul>
    </div>
  <{/if}>
</div>

<{if $assn|default:0}>
<script>
  var ES_EXAM_TOKEN = "<{$es_exam_token|default:''|escape:'javascript'}>";
  var ES_BASE_SCORE = parseInt("<{$base_score|default:70}>", 10);

  function showScoreStatus(type, message) {
    var cls = type === 'error' ? 'alert-danger' : 'alert-success';
    $('#ajax_status').html(
      '<div class="alert ' + cls + ' py-2 px-3 mb-0">' + $('<div>').text(message).html() + '</div>'
    );
  }

  function delete_func(asfsn, stud_id) {
    if (!window.confirm('<{$smarty.const._TAD_DEL_CONFIRM}>')) {
      return;
    }
    $('#del_asfsn').val(asfsn);
    $('#del_stud_id').val(stud_id);
    $('#delete_file_form').submit();
  }

  function emp_job(assn) {
    if (!window.confirm('這項是外部作業，會填入空作業紀錄，方便成績輸入用，確定要建立嗎？')) {
      return;
    }
    $('#emp_job_form').submit();
  }

  function save_score(doMode, tid, sdata, onSuccess) {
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
        showScoreStatus('ok', res.message);
        if (typeof onSuccess === 'function') {
          onSuccess(res);
        }
      } else {
        var msg = (res && res.message) ? res.message : '儲存失敗，請稍後再試';
        showScoreStatus('error', msg);
      }
    })
    .fail(function (xhr) {
      var msg = '連線失敗，請檢查網路或重新整理頁面';
      if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
        msg = xhr.responseJSON.message;
      }
      showScoreStatus('error', msg);
    });
  }

  $(function () {
    $(".assignment_fancy_<{$assn}>").fancybox({
      openEffect: 'elastic',
      closeEffect: 'elastic',
      autoSize: true,
      type: 'iframe',
      beforeClose: function () {
        window.location.reload();
      },
      afterShow: function () {
        $('.fancybox-iframe').contents().find('.score').focus();
      },
      fitToView: true,
      width: '90%',
      height: '100%',
      padding: 30,
      closeClick: false
    });

    $('.fa-rating').rating({
      hoverOnClear: false,
      theme: 'krajee-fas',
      step: 0.5,
      clearCaption: '未評',
      starCaptions: function (val) {
        return val;
      }
    });

    // 選取文字方便快速修改
    $('.score, .comment').on('focus', function () {
      $(this).select();
    });

    // 成績直接修改
    $('.score').on('change', function () {
      var $el = $(this);
      var v_id = $el.data('ref');
      var get_score = $.trim($el.val());
      $('#info_' + v_id).hide();

      if (get_score !== '') {
        var num = Number(get_score);
        if (!Number.isFinite(num) || num > 100 || num < 0 || Math.floor(num) !== num) {
          showScoreStatus('error', '輸入分數有問題，請輸入 0 到 100 的整數！');
          $el.val('').focus();
          return;
        }
        if (num < ES_BASE_SCORE) {
          showScoreStatus('error', '提醒：輸入分數（' + num + '）低於預設基本分（' + ES_BASE_SCORE + '）。');
          $('#info_' + v_id).show();
        }
      }
      save_score('score', v_id, get_score);
    });

    // 評語直接修改
    $('.comment').on('change', function () {
      var v_id = $(this).data('ref');
      save_score('comment', v_id, $(this).val());
    });

    // 清除學生作品說明
    $('.clean_memo').on('click', function () {
      if (!window.confirm('確定要清除這筆作品的說明文字嗎？')) {
        return;
      }
      var $btn = $(this);
      var v_id = $btn.data('ref');
      save_score('memo', v_id, '', function () {
        $btn.parent().empty();
      });
    });

    // 星等評分
    $('.fa-rating').on('change', function () {
      var v_id = $(this).data('ref');
      var rate_score = (100 - ES_BASE_SCORE) / 5;
      var get_score = Math.round(ES_BASE_SCORE + Number($(this).val()) * rate_score);
      $('#score_' + v_id).val(get_score);
      $('#info_' + v_id).toggle(get_score < ES_BASE_SCORE);
      save_score('score', v_id, get_score);
    });
  });
</script>
<{/if}>
