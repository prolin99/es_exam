<div class="mod-esexam-front">
  <{$toolbar|default:''}>

  <{if $now_op|default:'' == "list_tad_assignment_menu"}>
    <div class="esexam-page-header mt-3">
      <h1 class="esexam-page-title"><{$smarty.const._MD_TADASSIGN_SELECT_ASSN}></h1>
    </div>

    <{if $all|default:false}>
      <div class="esexam-panel">
        <div id="form1_error" class="alert alert-danger d-none" role="alert" aria-live="assertive"></div>

        <form action="index.php" method="post" id="myForm" enctype="multipart/form-data" onsubmit="return check_1();" novalidate>
          <div class="row mb-3">
            <label for="assn" class="col-md-2 col-form-label fw-semibold">
              主題 <span class="text-danger" aria-hidden="true">*</span><span class="esexam-sr-only">（必填）</span>
            </label>
            <div class="col-md-7">
              <select id="assn" name="assn" class="form-select form-control" required aria-required="true">
                <option value=""><{$smarty.const._MD_TADASSIGN_SELECT_ASSN}></option>
                <{foreach from=$all item=data}>
                  <option value="<{$data.assn}>" <{if $assn|default:0 == $data.assn}>selected<{/if}>>
                    <{$class_list_c[$data.class_id]|default:$data.class_id}> -- <{$data.title}> (<{$data.uid_name}>)
                  </option>
                <{/foreach}>
              </select>
            </div>
          </div>

          <div class="row mb-3">
            <label for="sit_id" class="col-md-2 col-form-label fw-semibold">
              你的座號 <span class="text-danger" aria-hidden="true">*</span><span class="esexam-sr-only">（必填）</span>
            </label>
            <div class="col-md-4">
              <input type="text" inputmode="numeric" id="sit_id" name="sit_id" class="form-control" placeholder="請輸入數字座號" autocomplete="off" required aria-required="true">
            </div>
          </div>

          <div class="row mb-3">
            <label for="passwd" class="col-md-2 col-form-label fw-semibold">
              上傳密碼 <span class="text-danger" aria-hidden="true">*</span><span class="esexam-sr-only">（必填）</span>
            </label>
            <div class="col-md-4">
              <input type="password" id="passwd" name="passwd" class="form-control" placeholder="這次作業的登入密碼" autocomplete="current-password" required aria-required="true">
            </div>
          </div>

          <div class="row">
            <div class="col-md-10 offset-md-2">
              <input type="hidden" name="op" value="login_es_exam">
              <button type="submit" class="btn btn-primary">
                <i class="fa fa-sign-in" aria-hidden="true"></i> 登入
              </button>
            </div>
          </div>
        </form>
      </div>

      <script>
        function showFormError(boxId, message, focusSelector) {
          var $box = $(boxId);
          $box.text(message).removeClass('d-none');
          if (focusSelector) {
            $(focusSelector).focus();
          }
        }

        function check_1() {
          $('#form1_error').addClass('d-none').text('');

          if (!$('#assn').val()) {
            showFormError('#form1_error', '需要選擇作業主題！', '#assn');
            return false;
          }

          var re = /^[0-9]+$/;
          var sitVal = $.trim($('#sit_id').val());
          if (!re.test(sitVal)) {
            showFormError('#form1_error', '輸入座號有問題，請輸入正確的數字座號！', '#sit_id');
            return false;
          }

          if ($.trim($('#passwd').val()) === '') {
            showFormError('#form1_error', '沒有輸入上傳密碼！', '#passwd');
            return false;
          }

          return true;
        }
      </script>
    <{elseif $isAdmin|default:false}>
      <div class="alert alert-info d-flex flex-wrap align-items-center justify-content-between gap-2" role="status">
        <span><{$smarty.const._MD_TADASSIGN_EMPTY}></span>
        <a href="admin/add.php" class="btn btn-primary btn-sm">
          <i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD}>
        </a>
      </div>
    <{else}>
      <div class="alert alert-info" role="status">
        <{$smarty.const._MD_TADASSIGN_EMPTY}>
      </div>
    <{/if}>

  <{elseif $now_op|default:'' == "tad_assignment_file_form"}>
    <div class="esexam-page-header mt-3">
      <h1 class="esexam-page-title"><{$title|default:''}></h1>
      <a href="index.php?assn=<{$assn|default:0}>" class="btn btn-outline-danger">
        <i class="fa fa-refresh" aria-hidden="true"></i> 姓名如果不正確，重新登入
      </a>
    </div>

    <{if $note|default:''}>
      <div class="alert alert-info" role="region" aria-label="作業說明">
        <{$note}>
      </div>
    <{/if}>

    <div class="esexam-panel">
      <div id="form2_error" class="alert alert-danger d-none" role="alert" aria-live="assertive"></div>

      <form action="index.php" method="post" id="myForm" enctype="multipart/form-data" onsubmit="return check_2();" novalidate>
        <div class="row mb-3 align-items-center">
          <div class="col-md-3 fw-semibold">你的姓名</div>
          <div class="col-md-9">
            <h2 class="h5 mb-0 text-primary">
              <{$class_list_c[$class_id]|default:$class_id}> <{$sit_id|default:''}> 號 <{$stud_data.name|default:''}>
            </h2>
          </div>
        </div>

        <{if $no_file|default:0 == 0}>
          <{if $upload_url|default:0 == 1}>
            <div class="row mb-3">
              <label for="show_name" class="col-md-3 col-form-label fw-semibold">
                貼上網址 <span class="text-danger" aria-hidden="true">*</span><span class="esexam-sr-only">（必填）</span>
              </label>
              <div class="col-md-9">
                <input type="url" id="show_name" name="show_name" class="form-control" value="<{$show_name|default:''}>" placeholder="貼上完整網路位置（例如 https://...）" required aria-required="true">
              </div>
            </div>
          <{else}>
            <div class="row mb-3">
              <label for="file" class="col-md-3 col-form-label fw-semibold">
                <{$smarty.const._MD_TADASSIGN_FILE}> <span class="text-danger" aria-hidden="true">*</span><span class="esexam-sr-only">（必填）</span>
              </label>
              <div class="col-md-9">
                <input id="file" name="file" type="file" class="form-control" <{$accept_filestr|default:''}> aria-describedby="file_ext_help" required aria-required="true">
                <div id="file_ext_help" class="form-text esexam-meta-muted mt-1">
                  上傳的副檔名限制：<{if $ext_file|default:''}><{$ext_file}><{else}>不限制<{/if}>
                </div>
              </div>
            </div>
          <{/if}>

          <{if $team_work|default:0 == 1}>
            <div class="row mb-3">
              <label for="team_sitid_list" class="col-md-3 col-form-label fw-semibold">組員座號</label>
              <div class="col-md-9">
                <input type="text" id="team_sitid_list" name="team_sitid_list" class="form-control" value="<{$team_sitid_list|default:''}>" placeholder="同組組員座號" aria-describedby="team_help">
                <div id="team_help" class="form-text esexam-meta-muted">多人座號之間請以空格或逗號分隔。</div>
              </div>
            </div>
          <{/if}>

          <div class="row mb-3">
            <label for="desc" class="col-md-3 col-form-label fw-semibold">作業說明</label>
            <div class="col-md-9">
              <textarea id="desc" name="desc" class="form-control" rows="4" placeholder="作業內容說明，可省略"><{$desc|default:''}></textarea>
            </div>
          </div>
        <{else}>
          <{if $team_work|default:0 == 1}>
            <div class="row mb-3">
              <label for="team_sitid_list" class="col-md-3 col-form-label fw-semibold">組員座號</label>
              <div class="col-md-9">
                <input type="text" id="team_sitid_list" name="team_sitid_list" class="form-control" value="<{$team_sitid_list|default:''}>" placeholder="同組組員座號" aria-describedby="team_help">
                <div id="team_help" class="form-text esexam-meta-muted">多人座號之間請以空格或逗號分隔。</div>
              </div>
            </div>
          <{/if}>

          <div class="row mb-3">
            <label for="desc" class="col-md-3 col-form-label fw-semibold">
              輸入文字處 <span class="text-danger" aria-hidden="true">*</span><span class="esexam-sr-only">（必填）</span>
            </label>
            <div class="col-md-9">
              <textarea id="desc" name="desc" class="form-control" rows="6" placeholder="請輸入作業文字內容" required aria-required="true"><{$desc|default:''}></textarea>
            </div>
          </div>
        <{/if}>

        <div class="row">
          <div class="col-md-9 offset-md-3 d-flex flex-wrap align-items-center gap-2">
            <input type="hidden" name="assn" value="<{$assn|default:0}>">
            <input type="hidden" name="op" value="insert_tad_assignment_file">
            <input type="hidden" name="passwd" value="<{$passwd|default:''}>">
            <input type="hidden" name="class_id" value="<{$class_id|default:''}>">
            <input type="hidden" name="sit_id" value="<{$sit_id|default:0}>">
            <input type="hidden" name="author" value="<{$stud_data.name|default:''}>">
            <input type="hidden" name="stud_id" value="<{$stud_data.stud_id|default:''}>">
            <{$XOOPS_TOKEN|default:''}>
            <button type="submit" class="btn btn-primary">
              <i class="fa fa-upload" aria-hidden="true"></i> <{$smarty.const._MD_SAVE}>
            </button>
            <span class="esexam-meta-muted">（上傳後記得再檢查展示作品是否正確！）</span>
          </div>
        </div>
      </form>
    </div>

    <script>
      function showUploadError(message, focusSelector) {
        var $box = $('#form2_error');
        $box.text(message).removeClass('d-none');
        if (focusSelector) {
          $(focusSelector).focus();
        }
      }

      function getFileExtension(filename) {
        if (!filename) {
          return '';
        }
        return filename.slice((filename.lastIndexOf('.') - 1 >>> 0) + 2);
      }

      function check_2() {
        $('#form2_error').addClass('d-none').text('');

        <{if $no_file|default:0 == 1}>
          if ($.trim($('#desc').val()) === '') {
            showUploadError('請輸入作業文字內容！', '#desc');
            return false;
          }
          return true;
        <{elseif $upload_url|default:0 == 1}>
          if ($.trim($('#show_name').val()) === '') {
            showUploadError('你還沒有填寫上傳網址！', '#show_name');
            return false;
          }
          return true;
        <{else}>
          var fn = $('#file').val();
          if (!fn) {
            showUploadError('你還沒有選擇要上傳的檔案！', '#file');
            return false;
          }
          if (getFileExtension(fn) === '') {
            showUploadError('要上傳的檔案沒有副檔名，請先另存檔名後再重新上傳！', '#file');
            return false;
          }
          <{if $j_ext_file|default:''}>
            var re = /\.(<{$j_ext_file}>)$/i;
            if (!re.test(fn)) {
              showUploadError('只允許上傳檔案的副檔名：<{$ext_file}>！', '#file');
              return false;
            }
          <{/if}>
          return true;
        <{/if}>
      }
    </script>
  <{/if}>
</div>
