<div class="mod-esexam-front">
  <{$toolbar|default:''}>

  <div class="esexam-page-header mt-3">
    <h1 class="esexam-page-title"><{$smarty.const._MD_TADASSIGN_SELECT_ASSN}></h1>
  </div>

  <div class="esexam-panel">
    <form method="get" action="show.php" class="row g-2 align-items-center">
      <div class="col-auto">
        <label for="select_assn" class="col-form-label fw-semibold">切換作業主題</label>
      </div>
      <div class="col-md-7">
        <select id="select_assn" name="assn" class="form-select form-control" onchange="if(this.value){window.location.href='show.php?assn='+encodeURIComponent(this.value);}">
          <option value=""><{$smarty.const._MD_TADASSIGN_SELECT_ASSN}></option>
          <{if $select_assn_all|default:false}>
            <{foreach from=$select_assn_all item=data}>
              <option value="<{$data.assn}>" <{if $assn|default:0 == $data.assn}>selected<{/if}>>
                <{$class_list_c[$data.class_id]|default:$data.class_id}> -- <{$data.title}> (<{$data.uid_name}>)
              </option>
            <{/foreach}>
          <{/if}>
        </select>
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary">前往</button>
      </div>
    </form>
  </div>

  <link rel="stylesheet" href="<{$xoops_url}>/modules/tadtools/fancyBox/source/jquery.fancybox.css" type="text/css">
  <script src="<{$xoops_url}>/modules/tadtools/fancyBox/lib/jquery.mousewheel.pack.js"></script>
  <script src="<{$xoops_url}>/modules/tadtools/fancyBox/source/jquery.fancybox.js"></script>

  <link rel="stylesheet" href="css/star-rating.css" media="all" type="text/css">
  <script src="js/star-rating.js"></script>

  <link rel="stylesheet" href="js/krajee-fas/theme.css" media="all" type="text/css">
  <script src="js/krajee-fas/theme.js"></script>

  <style>
    .fancybox-nav {
      width: 10%;
    }
  </style>

  <script>
    $(document).ready(function () {
      $(".assignment_fancy_<{$assn|default:0}>").fancybox({
        type: 'iframe',
        fitToView: true,
        width: '90%',
        height: '100%',
        autoSize: true,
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
    });

    function delete_func(asfsn, stud_id) {
      if (!window.confirm('<{$smarty.const._TAD_DEL_CONFIRM}>')) {
        return;
      }
      $('#del_asfsn').val(asfsn);
      $('#del_stud_id').val(stud_id);
      $('#delete_file_form').submit();
    }
  </script>

  <{if $isAdmin|default:false}>
    <form id="delete_file_form" action="show.php" method="post" class="d-none">
      <input type="hidden" name="op" value="delete_tad_assignment_file">
      <input type="hidden" name="assn" value="<{$assn|default:0}>">
      <input type="hidden" name="asfsn" id="del_asfsn" value="">
      <input type="hidden" name="stud_id" id="del_stud_id" value="">
      <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$es_exam_token|default:''}>">
    </form>
  <{/if}>

  <{if $assn|default:0}>
    <div class="esexam-page-header">
      <h2 class="h4 mb-0 fw-bold">
        <{$class_list_c[$class_id]|default:$class_id}> <{$title|default:''}>
      </h2>
      <div class="d-flex flex-wrap gap-2">
        <button class="btn btn-warning" type="button" onclick="window.location.reload()">
          <i class="fa fa-refresh" aria-hidden="true"></i> 重整
        </button>
        <a href="index.php?assn=<{$assn}>" class="btn btn-primary">
          <i class="fa fa-upload" aria-hidden="true"></i> <{$smarty.const._MD_UPLOAD}>
        </a>
        <{if $isAdmin|default:false}>
          <a href="admin/score.php?assn=<{$assn}>" class="btn btn-success">
            <i class="fa fa-check-square-o" aria-hidden="true"></i> 評分
          </a>
        <{/if}>
      </div>
    </div>

    <{if !($open_show|default:0)}>
      <div class="alert alert-info" role="status">
        <strong>注意！</strong> 這項主題作業未開放展示，只顯示上傳記錄！
      </div>
    <{/if}>

    <div class="esexam-panel" role="region" aria-labelledby="missing_heading">
      <h3 id="missing_heading" class="h6 fw-bold mb-2">未繳交作業名單</h3>
      <ul class="esexam-missing-list">
        <{assign var="has_missing" value=0}>
        <{foreach from=$class_students key=sit item=stud}>
          <{if !($stud.in|default:0)}>
            <{assign var="has_missing" value=1}>
            <li class="esexam-missing-item">
              <span class="esexam-badge-sit"><{$sit}></span>
              <{if $isAdmin|default:false}>
                <span><{$stud.name}></span>
              <{else}>
                <span>號</span>
              <{/if}>
            </li>
          <{/if}>
        <{/foreach}>
        <{if !$has_missing}>
          <li class="esexam-meta-muted">全班皆已繳交！</li>
        <{/if}>
      </ul>
    </div>

    <div class="esexam-table-wrap" tabindex="0" role="region" aria-label="已繳交作業作品列表">
      <table class="table table-hover align-middle esexam-table">
        <thead>
          <tr>
            <th scope="col">
              <a href="show.php?assn=<{$assn}>" class="esexam-sort-link" aria-label="依上傳時間排序" <{if ($order|default:'') != 'num_id'}>aria-current="true"<{/if}>>
                <span><{$smarty.const._MD_TADASSIGN_UP_TIME}></span>
                <i class="fa fa-sort" aria-hidden="true"></i>
              </a>
            </th>
            <th scope="col"><{$smarty.const._MD_TADASSIGN_FILENAME}></th>
            <th scope="col">
              <a href="show.php?assn=<{$assn}>&amp;order=num_id" class="esexam-sort-link" aria-label="依座號排序" <{if ($order|default:'') == 'num_id'}>aria-current="true"<{/if}>>
                <span>座號</span>
                <i class="fa fa-sort" aria-hidden="true"></i>
              </a>
            </th>
            <th scope="col"><{$smarty.const._MD_TADASSIGN_AUTHOR}></th>
            <th scope="col">表現</th>
            <{if $isAdmin|default:false}>
              <th scope="col"><{$smarty.const._TAD_FUNCTION}></th>
            <{/if}>
          </tr>
        </thead>
        <tbody>
          <{foreach from=$file_data item=all}>
            <tr <{if $all.old_file|default:0}>class="table-danger"<{/if}>>
              <td class="text-nowrap">
                <div><{$all.up_time}></div>
                <div class="esexam-meta-muted">
                  IP：<{$all.up_ip}>
                  <{if $all.old_file|default:0}>
                    <span class="badge bg-danger text-white ms-1">舊檔</span>
                  <{/if}>
                </div>
              </td>
              <td class="esexam-file-cell">
                <{if $open_show|default:0}>
                  <{if $all.show_name|default:''}>
                    <div><{$all.show_name}></div>
                    <{if $all.memo_plain|default:''}>
                      <div class="esexam-meta-muted" title="<{$all.memo_plain|escape}>"><{$all.memo_plain|truncate:30}></div>
                    <{/if}>
                  <{else}>
                    <{if $ifram_show|default:0}>
                      <div>
                        <a href="show_file.php?assn=<{$all.assn}>&amp;stud_id=<{$all.stud_id}>&amp;asfsn=<{$all.asfsn}>&amp;sub_name=<{$all.sub_name}>&amp;score_bar=<{$all.score_bar}>"
                           class="assignment_fancy_<{$assn}>"
                           rel="group"
                           title="<{$all.sit_id}>.<{$all.author}> (<{$all.up_time}>) <{$all.file_name|escape}>"
                           target="show">
                          <{$all.file_name|truncate:25}>
                        </a>
                      </div>
                    <{else}>
                      <div>
                        <a href="<{$smarty.const._TAD_ASSIGNMENT_UPLOAD_URL}><{$all.assn}>/<{$all.asfsn}>.<{$all.sub_name}>"
                           class="assignment_fancy_<{$assn}>"
                           rel="group"
                           title="<{$all.sit_id}>.<{$all.author}> (<{$all.up_time}>) <{$all.file_name|escape}>">
                          <{$all.file_name|truncate:25}>
                        </a>
                      </div>
                    <{/if}>
                    <{if $all.memo_plain|default:''}>
                      <div class="esexam-meta-muted" title="<{$all.memo_plain|escape}>"><{$all.memo_plain|truncate:30}></div>
                    <{/if}>
                  <{/if}>
                <{else}>
                  <span class="esexam-meta-muted">不展示作品</span>
                <{/if}>
              </td>
              <td><{$all.sit_id}></td>
              <td>
                <{$all.author}>
                <{if $class_students[$all.sit_id].team_sitid_list_name|default:''}>
                  <div class="esexam-meta-muted">組員：<{$class_students[$all.sit_id].team_sitid_list_name}></div>
                <{/if}>
              </td>
              <td>
                <{if $all.score|default:0}>
                  <div class="d-flex flex-wrap align-items-center gap-2">
                    <input type="text"
                           readonly
                           class="fa-rating"
                           value="<{$all.score_star|default:0}>"
                           data-min="0"
                           data-max="5"
                           data-step="0.5"
                           data-size="xs"
                           aria-label="座號 <{$all.sit_id}> 表現星等 <{$all.score_star|string_format:'%.1f'}> 顆星">
                    <{if $all.comment|default:''}>
                      <span><{$all.comment}></span>
                    <{/if}>
                  </div>
                <{/if}>
              </td>
              <{if $isAdmin|default:false}>
                <td class="text-nowrap">
                  <button type="button"
                          onclick="delete_func(<{$all.asfsn}>, '<{$all.stud_id|escape:'javascript'}>');"
                          class="btn btn-sm btn-danger"
                          aria-label="刪除座號 <{$all.sit_id}> <{$all.author}> 的作品">
                    <i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}>
                  </button>
                </td>
              <{/if}>
            </tr>
          <{foreachelse}>
            <tr>
              <td colspan="<{if $isAdmin|default:false}>6<{else}>5<{/if}>" class="text-center py-4 esexam-meta-muted">
                目前尚無學生上傳作品。
              </td>
            </tr>
          <{/foreach}>
        </tbody>
      </table>
    </div>
  <{/if}>
</div>
