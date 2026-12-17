<div class="container-fluid mod-esexam-admin">
  <div class="mod-page-header">
    <h1 class="mod-page-title">
      <{if $assn|default:0}>編輯上傳主題 #<{$assn}><{else}><{$smarty.const._MA_INPUT_FORM}><{/if}>
    </h1>
    <div class="mod-header-actions">
      <a href="main.php" class="btn btn-secondary">
        <i class="fa fa-arrow-left" aria-hidden="true"></i> 返回主題一覽
      </a>
    </div>
  </div>

  <div class="mod-panel">
    <div id="add_form_error" class="alert alert-danger d-none" role="alert" aria-live="assertive"></div>
    <form action="add.php" method="post" id="myForm" name="myForm" enctype="multipart/form-data">
      <{if !($assn|default:0)}>
        <fieldset class="row mb-3">
          <legend class="col-md-3 col-form-label fw-semibold pt-0">
            選擇班級（可多選） <span class="text-danger" aria-hidden="true">*</span><span class="esexam-sr-only">（必填）</span>
          </legend>
          <div class="col-md-9">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
              <button type="button" id="btn_select_all_class" class="btn btn-sm btn-outline-primary">
                <i class="fa fa-check-square-o" aria-hidden="true"></i> 全選
              </button>
              <button type="button" id="btn_clear_all_class" class="btn btn-sm btn-outline-secondary">
                <i class="fa fa-square-o" aria-hidden="true"></i> 清除選擇
              </button>
              <span class="mod-meta-muted small">直接點選班級即可複選，不需要按住 Ctrl 鍵。</span>
            </div>

            <div class="esexam-class-box" role="group" aria-label="班級多選清單">
              <div class="esexam-class-grid">
                <{foreach from=$class_list_c key=cid item=cname}>
                  <label class="esexam-class-chip" for="class_id_<{$cid|escape}>">
                    <input type="checkbox"
                           class="form-check-input class-id-checkbox"
                           id="class_id_<{$cid|escape}>"
                           name="class_id[]"
                           value="<{$cid|escape}>"
                           data-label="<{$cname|escape}>">
                    <span><{$cname}></span>
                  </label>
                <{/foreach}>
              </div>
            </div>

            <div id="selected_class_summary" class="esexam-selected-summary" role="status" aria-live="polite">
              <span class="mod-meta-muted">尚未選擇任何班級</span>
            </div>
          </div>
        </fieldset>
      <{else}>
        <div class="row mb-3 align-items-center">
          <div class="col-md-3 fw-semibold">班級</div>
          <div class="col-md-9">
            <span class="badge bg-primary fs-6"><{$class_list_c[$class_id]|default:$class_id}></span>
          </div>
        </div>
      <{/if}>

      <div class="row mb-3">
        <label for="title" class="col-md-3 col-form-label fw-semibold">
          <{$smarty.const._MA_TADASSIGN_TITLE}> <span class="text-danger" aria-hidden="true">*</span><span class="esexam-sr-only">（必填）</span>
        </label>
        <div class="col-md-7">
          <input id="title" class="form-control" type="text" name="title" value="<{$title|default:''|escape}>" placeholder="<{$smarty.const._MA_TADASSIGN_TITLE}>" required aria-required="true">
        </div>
      </div>

      <div class="row mb-3">
        <label for="passwd" class="col-md-3 col-form-label fw-semibold"><{$smarty.const._MA_TADASSIGN_PASSWD}></label>
        <div class="col-md-4">
          <input id="passwd" type="text" class="form-control" name="passwd" value="<{$passwd|default:''|escape}>" placeholder="<{$smarty.const._MA_TADASSIGN_PASSWD}>" aria-describedby="passwd_help">
        </div>
        <div id="passwd_help" class="col-md-5 col-form-label mod-meta-muted"><{$smarty.const._MA_TADASSIGN_PASSWD_DESC}></div>
      </div>

      <div class="row mb-3">
        <label for="ext_file" class="col-md-3 col-form-label fw-semibold">限制上傳的副檔名</label>
        <div class="col-md-4">
          <input id="ext_file" class="form-control" type="text" name="ext_file" value="<{$ext_file|default:''|escape}>" placeholder="例：jpg,jpeg,png" aria-describedby="ext_file_help">
        </div>
        <div id="ext_file_help" class="col-md-5 col-form-label mod-meta-muted">
          以逗號分隔多種副檔名，依此類別做線上展示（如 pdf, sb3, jpg），空白表示不限制。
        </div>
      </div>

      <div class="row mb-3">
        <label for="note" class="col-md-3 col-form-label fw-semibold"><{$smarty.const._MA_TADASSIGN_NOTE}></label>
        <div class="col-md-7">
          <textarea id="note" name="note" class="form-control" rows="4" placeholder="<{$smarty.const._MA_TADASSIGN_NOTE}>"><{$note|default:''}></textarea>
        </div>
      </div>

      <fieldset class="border-top pt-3 mt-3">
        <legend class="h6 fw-bold mb-3">作業模式與展示選項</legend>

        <div class="row mb-3 align-items-center">
          <div class="col-md-3 fw-semibold">學生上傳作業</div>
          <div class="col-md-9">
            <div class="form-check form-switch">
              <input type="checkbox" role="switch" class="form-check-input" name="upload_mode" value="1" id="upload_mode" <{if $upload_mode|default:0 == 1}>checked<{/if}> aria-describedby="upload_mode_help">
              <label class="form-check-label" for="upload_mode">開放學生上傳</label>
              <div id="upload_mode_help" class="form-text mod-meta-muted">關閉時用於外部作品或上課表現評分。</div>
            </div>
          </div>
        </div>

        <div class="row mb-3 align-items-center">
          <div class="col-md-3 fw-semibold">分組作業</div>
          <div class="col-md-9">
            <div class="form-check form-switch">
              <input type="checkbox" role="switch" class="form-check-input" name="team_work" value="1" id="team_work" <{if $team_work|default:0 == 1}>checked<{/if}> aria-describedby="team_work_help">
              <label class="form-check-label" for="team_work">啟用分組模式</label>
              <div id="team_work_help" class="form-text mod-meta-muted">分組作業只需組長上傳作品，並加註組員座號。</div>
            </div>
          </div>
        </div>

        <div class="row mb-3 align-items-center">
          <div class="col-md-3 fw-semibold">只傳網址</div>
          <div class="col-md-9">
            <div class="form-check form-switch">
              <input type="checkbox" role="switch" class="form-check-input" name="upload_url" value="1" id="upload_url" <{if $upload_url|default:0 == 1}>checked<{/if}> aria-describedby="upload_url_help">
              <label class="form-check-label" for="upload_url">僅貼上作品網址</label>
              <div id="upload_url_help" class="form-text mod-meta-muted">不上傳檔案，只貼上網址（如 Scratch、YouTube、Tinkercad 作品）。</div>
            </div>
          </div>
        </div>

        <div class="row mb-3 align-items-center">
          <div class="col-md-3 fw-semibold">只撰寫文字上傳</div>
          <div class="col-md-9">
            <div class="form-check form-switch">
              <input type="checkbox" role="switch" class="form-check-input" name="no_file" value="1" id="no_file" <{if $no_file|default:0 == 1}>checked<{/if}> aria-describedby="no_file_help">
              <label class="form-check-label" for="no_file">純文字作答</label>
              <div id="no_file_help" class="form-text mod-meta-muted">只有文字欄位、無檔案上傳，用於純文字心得寫作。</div>
            </div>
          </div>
        </div>

        <div class="row mb-3 align-items-center">
          <div class="col-md-3 fw-semibold"><{$smarty.const._MA_TADASSIGN_SHOW}></div>
          <div class="col-md-9">
            <div class="form-check form-switch">
              <input type="checkbox" role="switch" class="form-check-input" name="open_show" value="1" id="open_show" <{if $open_show|default:0 == 1}>checked<{/if}> aria-describedby="open_show_help">
              <label class="form-check-label" for="open_show">開放作品展示</label>
              <div id="open_show_help" class="form-text mod-meta-muted">開放所有人查看與觀摩作品。</div>
            </div>
          </div>
        </div>

        <div class="row mb-3 align-items-center">
          <div class="col-md-3 fw-semibold">雲端觀看</div>
          <div class="col-md-9">
            <div class="form-check form-switch">
              <input type="checkbox" role="switch" class="form-check-input" name="gview_mode" value="1" id="gview_mode" <{if $gview_mode|default:0 == 1}>checked<{/if}> aria-describedby="gview_mode_help">
              <label class="form-check-label" for="gview_mode">評分時使用雲端觀看</label>
              <div id="gview_mode_help" class="form-text mod-meta-muted">針對文件類檔案嘗試使用 Google Docs Viewer 內嵌檢視。</div>
            </div>
          </div>
        </div>
      </fieldset>

      <div class="row mt-4">
        <div class="col-md-9 offset-md-3 d-flex gap-2">
          <input type="hidden" name="op" value="<{$op|default:'insert_tad_assignment'}>">
          <input type="hidden" name="assn" value="<{$assn|default:0}>">
          <{$XOOPS_TOKEN|default:''}>
          <button type="submit" class="btn btn-primary">
            <i class="fa fa-floppy-o" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}>
          </button>
          <a href="main.php" class="btn btn-secondary">取消</a>
        </div>
      </div>
    </form>
  </div>
</div>

<{if !($assn|default:0)}>
<script>
  $(function () {
    function updateSelectedClasses() {
      var $checked = $('.class-id-checkbox:checked');
      $('.class-id-checkbox').each(function () {
        $(this).closest('.esexam-class-chip').toggleClass('is-selected', this.checked);
      });

      var $summary = $('#selected_class_summary');
      if ($checked.length === 0) {
        $summary.html('<span class="mod-meta-muted">尚未選擇任何班級</span>');
        return;
      }

      var html = '<strong class="me-2 text-primary">已選擇班級（' + $checked.length + ' 班）：</strong>';
      $checked.each(function () {
        var label = $(this).data('label');
        html += '<span class="esexam-selected-badge">' + $('<div>').text(label).html() + '</span>';
      });
      $summary.html(html);
      $('#add_form_error').addClass('d-none').text('');
    }

    $('.class-id-checkbox').on('change', updateSelectedClasses);

    $('#btn_select_all_class').on('click', function () {
      $('.class-id-checkbox').prop('checked', true);
      updateSelectedClasses();
    });

    $('#btn_clear_all_class').on('click', function () {
      $('.class-id-checkbox').prop('checked', false);
      updateSelectedClasses();
    });

    $('#myForm').on('submit', function (e) {
      if ($('.class-id-checkbox:checked').length === 0) {
        e.preventDefault();
        $('#add_form_error').text('請至少選擇一個班級！').removeClass('d-none');
        $('.class-id-checkbox').first().focus();
        return false;
      }
      return true;
    });

    updateSelectedClasses();
  });
</script>
<{/if}>
