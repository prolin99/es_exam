<div class="container-fluid mod-esexam-admin">
  <div class="mod-page-header">
    <h1 class="mod-page-title"><{$smarty.const._MA_TADASSIGN_ASSN_LIST}></h1>
    <div class="mod-header-actions">
      <a href="add.php" class="btn btn-primary">
        <i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MI_ESEXAM_ADMENU2}>
      </a>
    </div>
  </div>

  <div id="ajax_status" class="mod-status-banner" role="status" aria-live="polite"></div>

  <form id="delete_exam_form" action="main.php" method="post" class="d-none">
    <input type="hidden" name="op" value="delete_tad_assignment">
    <input type="hidden" name="assn" id="del_exam_assn" value="">
    <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$es_exam_token|default:''}>">
  </form>

  <div class="mod-table-wrap" tabindex="0" role="region" aria-label="<{$smarty.const._MA_TADASSIGN_ASSN_LIST}>">
    <table class="table table-striped table-hover align-middle mod-table">
      <thead>
        <tr>
          <th scope="col">班級</th>
          <th scope="col"><{$smarty.const._MA_TADASSIGN_ASSN}>-<{$smarty.const._MA_TADASSIGN_TITLE}></th>
          <th scope="col"><{$smarty.const._MA_TADASSIGN_PASSWD}></th>
          <th scope="col"><{$smarty.const._MA_TADASSIGN_UID}></th>
          <th scope="col" class="text-center">開放上傳</th>
          <th scope="col" class="text-center"><{$smarty.const._MA_TADASSIGN_SHOW}></th>
          <th scope="col" class="text-center">雲端觀看</th>
          <th scope="col"><{$smarty.const._TAD_FUNCTION}></th>
        </tr>
      </thead>
      <tbody>
        <{foreach from=$all_data item=as}>
          <tr <{if !($as.is_own|default:false)}>class="table-warning"<{/if}>>
            <td class="text-nowrap">
              <{$class_list_c[$as.class_id]|default:$as.class_id}>
              <{if !($as.is_own|default:false)}>
                <span class="badge bg-secondary text-white ms-1">其他教師</span>
              <{/if}>
            </td>
            <td>
              <span class="mod-meta-muted me-1">#<{$as.assn}></span>
              <a href="../show.php?assn=<{$as.assn}>" class="fw-semibold"><{$as.title}></a>
            </td>
            <td>
              <input id="pwd_<{$as.assn}>"
                     type="text"
                     class="form-control form-control-sm esexam-pwd-input pwd"
                     value="<{$as.passwd|escape}>"
                     data-assn="<{$as.assn}>"
                     data-prev="<{$as.passwd|escape}>"
                     aria-label="修改 <{$class_list_c[$as.class_id]|default:$as.class_id}> <{$as.title|escape}> 的上傳密碼"
                     title="修改後離開欄位會自動儲存">
            </td>
            <td class="text-nowrap"><{$as.uid_name}></td>
            <td class="text-center">
              <div class="form-check form-switch esexam-switch-wrap m-0">
                <input type="checkbox"
                       role="switch"
                       class="form-check-input exam-toggle"
                       id="upload_<{$as.assn}>"
                       data-mode="upload"
                       data-assn="<{$as.assn}>"
                       aria-label="切換 <{$class_list_c[$as.class_id]|default:$as.class_id}> <{$as.title|escape}> 是否開放上傳"
                       <{if $as.upload_mode == 1}>checked<{/if}>>
              </div>
            </td>
            <td class="text-center">
              <div class="form-check form-switch esexam-switch-wrap m-0">
                <input type="checkbox"
                       role="switch"
                       class="form-check-input exam-toggle"
                       id="openshow_<{$as.assn}>"
                       data-mode="openshow"
                       data-assn="<{$as.assn}>"
                       aria-label="切換 <{$class_list_c[$as.class_id]|default:$as.class_id}> <{$as.title|escape}> 是否開放作品展示"
                       <{if $as.open_show == 1}>checked<{/if}>>
              </div>
            </td>
            <td class="text-center">
              <div class="form-check form-switch esexam-switch-wrap m-0">
                <input type="checkbox"
                       role="switch"
                       class="form-check-input exam-toggle"
                       id="gviewmode_<{$as.assn}>"
                       data-mode="gviewmode"
                       data-assn="<{$as.assn}>"
                       aria-label="切換 <{$class_list_c[$as.class_id]|default:$as.class_id}> <{$as.title|escape}> 是否啟用雲端觀看"
                       <{if $as.gview_mode == 1}>checked<{/if}>>
              </div>
            </td>
            <td class="mod-actions-cell">
              <a href="score.php?op=score&amp;assn=<{$as.assn}>" class="btn btn-sm btn-success">
                <i class="fa fa-check-square-o" aria-hidden="true"></i> 評分
              </a>
              <a href="add.php?op=tad_assignment_form&amp;assn=<{$as.assn}>" class="btn btn-sm btn-warning">
                <i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}>
              </a>
              <button type="button"
                      onclick="delete_tad_assignment_func(<{$as.assn}>);"
                      class="btn btn-sm btn-danger"
                      aria-label="刪除主題 <{$as.title|escape}>">
                <i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}>
              </button>
            </td>
          </tr>
        <{foreachelse}>
          <tr>
            <td colspan="8" class="text-center py-4 mod-meta-muted">本學期尚無建立任何作業主題。</td>
          </tr>
        <{/foreach}>
      </tbody>
    </table>
  </div>

  <{if $bar|default:''}>
    <div class="my-4">
      <{$bar}>
    </div>
  <{/if}>
</div>

<script>
  var ES_EXAM_TOKEN = "<{$es_exam_token|default:''|escape:'javascript'}>";

  function delete_tad_assignment_func(assn) {
    if (!window.confirm("<{$smarty.const._TAD_DEL_CONFIRM}>")) {
      return;
    }
    $('#del_exam_assn').val(assn);
    $('#delete_exam_form').submit();
  }

  function showAjaxStatus(type, message) {
    var cls = type === 'error' ? 'alert-danger' : 'alert-success';
    $('#ajax_status').html(
      '<div class="alert ' + cls + ' py-2 px-3 mb-0">' + $('<div>').text(message).html() + '</div>'
    );
  }

  function setExamData(doMode, idMode, assnId, sdata, $el, onErrorRollback) {
    $el.prop('disabled', true);
    $.ajax({
      url: 'ajax_set_exam_data.php',
      type: 'POST',
      dataType: 'json',
      data: {
        do: doMode,
        id: assnId,
        id_mode: idMode,
        setdata: sdata,
        XOOPS_TOKEN_REQUEST: ES_EXAM_TOKEN
      }
    })
    .done(function (res) {
      if (res && res.status === 'ok') {
        showAjaxStatus('ok', '主題 #' + assnId + '：' + res.message);
        if (doMode === 'pwd') {
          $el.data('prev', sdata);
        }
      } else {
        var msg = (res && res.message) ? res.message : '儲存失敗，請稍後再試';
        showAjaxStatus('error', '主題 #' + assnId + '：' + msg);
        if (typeof onErrorRollback === 'function') {
          onErrorRollback();
        }
      }
    })
    .fail(function (xhr) {
      var msg = '連線失敗，請檢查網路或重新整理頁面';
      if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
        msg = xhr.responseJSON.message;
      }
      showAjaxStatus('error', '主題 #' + assnId + '：' + msg);
      if (typeof onErrorRollback === 'function') {
        onErrorRollback();
      }
    })
    .always(function () {
      $el.prop('disabled', false);
    });
  }

  $(function () {
    // 切換上傳、展示、雲端觀看開關
    $('.exam-toggle').on('change', function () {
      var $cb = $(this);
      var idMode = $cb.data('mode');
      var assnId = $cb.data('assn');
      var state = $cb.is(':checked') ? 'true' : 'false';
      setExamData(idMode, idMode, assnId, state, $cb, function () {
        $cb.prop('checked', !$cb.is(':checked'));
      });
    });

    // 密碼更改
    $('.pwd').on('focus', function () {
      $(this).select();
    }).on('change', function () {
      var $input = $(this);
      var assnId = $input.data('assn');
      var prevVal = $input.data('prev');
      var newPwd = $input.val();
      setExamData('pwd', 'pwd', assnId, newPwd, $input, function () {
        $input.val(prevVal);
      });
    });
  });
</script>
