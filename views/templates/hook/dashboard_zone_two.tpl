<section id="qscountryreport" class="panel widget">
  <header class="panel-heading">
    <i class="icon-globe"></i> {l s='Sales by Country' d='Modules.Qscountryreport.Admin'}
    <span class="panel-heading-action">
      <a class="list-toolbar-btn" href="#" onclick="refreshDashboard('qscountryreport'); return false;" title="{l s='Refresh' d='Admin.Actions'}">
        <i class="process-icon-refresh"></i>
      </a>
    </span>
  </header>
  <section>
    <p id="qscountryreport_dates">{$date_range|escape:'htmlall':'UTF-8'}</p>
    <div class="table-responsive">
      <table class="table data_table" id="qscountryreport_table">
        <thead></thead>
        <tbody></tbody>
      </table>
    </div>
    <p class="help-block">{l s='Paid orders by delivery country, without shipping costs. The countries add up to the Sales figure in the Dashboard box.' d='Modules.Qscountryreport.Admin'}</p>
  </section>
</section>
