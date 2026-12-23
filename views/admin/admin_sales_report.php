<div class="content-header admin-panel-fade">
    <h1>📈 網店銷售業績數據報告</h1>
    <p>審查全店光學機材之營收走勢。系統預設展示最近常看範圍，您亦可隨時解鎖自訂時間軸。</p>
</div>

<div class="table-container admin-panel-fade" style="padding: 24px; margin-bottom: 24px; background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.15);">
    
    <div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 20px; flex-wrap: wrap;">
        
        <div style="display: flex; gap: 20px; align-items: center; flex-wrap: wrap; flex: 1;">
            
            <div style="display: flex; flex-direction: column; gap: 6px;">
                <span style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">報告時間模式</span>
                <select id="report-range" onchange="handleRangeChange()" style="padding: 10px 14px; background: #17171f; border: 1px solid var(--border-color); border-radius: 8px; color: #fff; font-size: 13px; outline: none; cursor: pointer; min-width: 180px;">
                    <option value="7days" selected>最近 7 天 (預設概覽)</option>
                    <option value="today">今日即時營業額</option>
                    <option value="this_month">本月累計營收</option>
                    <option value="by_month">📅 按特定年月份篩選...</option>
                    <option value="custom_range">🗓️ 自訂精確日期範圍...</option>
                </select>
            </div>

            <div id="filter-month-container" style="display: none; gap: 16px; opacity: 0; transform: translateY(-6px); transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1); align-items: center;">
                <div style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">年份</span>
                    <select id="report-year" onchange="updateSalesReport()" style="padding: 10px 14px; background: #17171f; border: 1px solid var(--border-color); border-radius: 8px; color: #fff; font-size: 13px; outline: none; cursor: pointer; min-width: 100px;">
                        <option value="2026" selected>2026 年</option>
                        <option value="2025">2025 年</option>
                    </select>
                </div>
                <div style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">月份</span>
                    <select id="report-month" onchange="updateSalesReport()" style="padding: 10px 14px; background: #17171f; border: 1px solid var(--border-color); border-radius: 8px; color: #fff; font-size: 13px; outline: none; cursor: pointer; min-width: 100px;">
                        <option value="06" selected>6 月</option>
                        <option value="05">5 月</option>
                        <option value="04">4 月</option>
                    </select>
                </div>
            </div>

            <div id="filter-custom-container" style="display: none; gap: 12px; opacity: 0; transform: translateY(-6px); transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1); align-items: center;">
                <div style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">開始日期 (Start)</span>
                    <input type="date" id="start-date" value="2026-06-01" onchange="updateSalesReport()" style="padding: 9px 14px; background: #17171f; border: 1px solid var(--border-color); border-radius: 8px; color: #fff; font-size: 13px; outline: none;">
                </div>
                <span style="color: var(--text-muted); margin-top: 18px; font-size: 13px;">至</span>
                <div style="display: flex; flex-direction: column; gap: 6px;">
                    <span style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">結束日期 (End)</span>
                    <input type="date" id="end-date" value="2026-06-12" onchange="updateSalesReport()" style="padding: 9px 14px; background: #17171f; border: 1px solid var(--border-color); border-radius: 8px; color: #fff; font-size: 13px; outline: none;">
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 6px;">
                <span style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">相機品牌系統</span>
                <select id="report-brand" onchange="updateSalesReport()" style="padding: 10px 14px; background: #17171f; border: 1px solid var(--border-color); border-radius: 8px; color: #fff; font-size: 13px; outline: none; cursor: pointer; min-width: 120px;">
                    <option value="all" selected>所有品牌</option>
                    <option value="Sony">Sony (索尼)</option>
                    <option value="Canon">Canon (佳能)</option>
                </select>
            </div>

        </div>

        <div style="font-size: 12px; color: var(--status-shipped); background: rgba(52, 199, 89, 0.08); padding: 8px 16px; border-radius: 20px; font-weight: 600; border: 1px solid rgba(52, 199, 89, 0.15); height: fit-content;" id="sync-status">
            ● 數據已實時與 DB 同步
        </div>
    </div>
</div>

<div class="summary-cards admin-panel-fade" style="margin-bottom: 24px;">
    <div class="card">
        <h3>篩選範圍總營業額</h3>
        <div class="card-value success" id="stat-revenue">$35,200.00</div>
    </div>
    <div class="card">
        <h3>成功交易訂單數</h3>
        <div class="card-value" style="color: #fff;" id="stat-orders">2 筆</div>
    </div>
    <div class="card">
        <h3>售出商品總件數</h3>
        <div class="card-value" style="color: var(--status-pending);" id="stat-items">2 件</div>
    </div>
</div>

<div class="table-container admin-panel-fade" style="margin-bottom: 24px; background: var(--card-bg); border: 1px solid var(--border-color); padding: 32px; border-radius: 16px;">
    <h2 id="chart-title" style="font-size: 15px; font-weight: 700; letter-spacing: 0.5px; margin-bottom: 30px;">📊 最近 7 天之每日營收走勢 (HKD)</h2>
    
    <div style="display: flex; justify-content: space-between; align-items: flex-end; height: 180px; padding: 0 20px; border-bottom: 2px solid var(--border-color); position: relative; margin-bottom: 12px;">
        <div style="display: flex; flex-direction: column; align-items: center; flex: 1; gap: 8px;">
            <span style="font-size: 11px; color: var(--text-muted); font-family: monospace;" id="val-1">$18,000</span>
            <div id="bar-1" style="width: 24px; height: 95px; background: linear-gradient(to top, var(--accent-blue), #5ac8fa); border-radius: 6px 6px 0 0; box-shadow: 0 0 15px rgba(0,122,255,0.25); transition: height 0.4s ease;"></div>
            <span style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">06-06</span>
        </div>
        <div style="display: flex; flex-direction: column; align-items: center; flex: 1; gap: 8px;">
            <span style="font-size: 11px; color: var(--text-muted); font-family: monospace;" id="val-2">$0</span>
            <div id="bar-2" style="width: 24px; height: 5px; background: rgba(255,255,255,0.05); border-radius: 6px 6px 0 0; transition: height 0.4s ease;"></div>
            <span style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">06-07</span>
        </div>
        <div style="display: flex; flex-direction: column; align-items: center; flex: 1; gap: 8px;">
            <span style="font-size: 11px; color: var(--text-muted); font-family: monospace;" id="val-3">$17,200</span>
            <div id="bar-3" style="width: 24px; height: 90px; background: linear-gradient(to top, var(--accent-blue), #5ac8fa); border-radius: 6px 6px 0 0; box-shadow: 0 0 15px rgba(0,122,255,0.25); transition: height 0.4s ease;"></div>
            <span style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">06-08</span>
        </div>
        <div style="display: flex; flex-direction: column; align-items: center; flex: 1; gap: 8px;">
            <span style="font-size: 11px; color: var(--text-muted); font-family: monospace;" id="val-4">$0</span>
            <div id="bar-4" style="width: 24px; height: 5px; background: rgba(255,255,255,0.05); border-radius: 6px 6px 0 0; transition: height 0.4s ease;"></div>
            <span style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">06-09</span>
        </div>
        <div style="display: flex; flex-direction: column; align-items: center; flex: 1; gap: 8px;">
            <span style="font-size: 11px; color: var(--text-muted); font-family: monospace;" id="val-5">$0</span>
            <div id="bar-5" style="width: 24px; height: 5px; background: rgba(255,255,255,0.05); border-radius: 6px 6px 0 0; transition: height 0.4s ease;"></div>
            <span style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">06-10</span>
        </div>
        <div style="display: flex; flex-direction: column; align-items: center; flex: 1; gap: 8px;">
            <span style="font-size: 11px; color: var(--text-muted); font-family: monospace;" id="val-6">$0</span>
            <div id="bar-6" style="width: 24px; height: 5px; background: rgba(255,255,255,0.05); border-radius: 6px 6px 0 0; transition: height 0.4s ease;"></div>
            <span style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">06-11</span>
        </div>
        <div style="display: flex; flex-direction: column; align-items: center; flex: 1; gap: 8px;">
            <span style="font-size: 11px; color: var(--text-muted); font-family: monospace;" id="val-7">$0</span>
            <div id="bar-7" style="width: 24px; height: 5px; background: rgba(255,255,255,0.05); border-radius: 6px 6px 0 0; transition: height 0.4s ease;"></div>
            <span style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">今日</span>
        </div>
    </div>
</div>

<div class="table-container admin-panel-fade">
    <h2>🏆 篩選範圍內商品銷量排行榜</h2>
    <table class="admin-table" id="report-table">
        <thead>
            <tr><th>排名</th><th>商品名稱</th><th>所屬系統</th><th>總售出數量</th><th style="text-align: right;">創造營業總額 (HKD)</th></tr>
        </thead>
        <tbody id="report-tbody">
            <tr>
                <td><strong>#1</strong></td><td>Sony Alpha 7 IV</td>
                <td><span class="status-badge" style="background: rgba(0, 122, 255, 0.1); color: var(--accent-blue);">Sony</span></td>
                <td><strong>1 件</strong></td><td style="text-align: right; font-weight: 700; color: #fff;">$18,000.00</td>
            </tr>
            <tr>
                <td><strong>#2</strong></td><td>Canon RF 50mm f/1.2L USM</td>
                <td><span class="status-badge" style="background: rgba(255, 149, 0, 0.1); color: #ff9500;">Canon</span></td>
                <td><strong>1 件</strong></td><td style="text-align: right; font-weight: 700; color: #fff;">$17,200.00</td>
            </tr>
        </tbody>
    </table>
</div>

<script>
function handleRangeChange() {
    const range = document.getElementById('report-range').value;
    const monthBox = document.getElementById('filter-month-container');
    const customBox = document.getElementById('filter-custom-container');

    // 第一步：先將進階面板收起，重設不透明度與位移
    monthBox.style.display = 'none';
    monthBox.style.opacity = '0';
    monthBox.style.transform = 'translateY(-6px)';

    customBox.style.display = 'none';
    customBox.style.opacity = '0';
    customBox.style.transform = 'translateY(-6px)';

    // 第二步：根據員工的點選，精準「動態彈出」對應的月份或日曆抽屜
    if (range === 'by_month') {
        monthBox.style.display = 'flex';
        // 利用微延遲，確保瀏覽器能渲染出 CSS Transition 的滑動動畫 
        setTimeout(() => {
            monthBox.style.opacity = '1';
            monthBox.style.transform = 'translateY(0)';
        }, 15);
    } else if (range === 'custom_range') {
        customBox.style.display = 'flex';
        setTimeout(() => {
            customBox.style.opacity = '1';
            customBox.style.transform = 'translateY(0)';
        }, 15);
    }

    // 觸發報表核心計算
    updateSalesReport();
}

// 報表數據模擬渲染流
function updateSalesReport() {
    const range = document.getElementById('report-range').value;
    const year = document.getElementById('report-year').value;
    const month = document.getElementById('report-month').value;
    const brand = document.getElementById('report-brand').value;
    const syncStatus = document.getElementById('sync-status');
    
    const startDate = document.getElementById('start-date').value;
    const endDate = document.getElementById('end-date').value;

    syncStatus.innerText = "⏳ 正在重新計算營收矩陣...";
    syncStatus.style.color = "var(--status-pending)";
    syncStatus.style.background = "rgba(255, 149, 0, 0.08)";

    setTimeout(() => {
        // 安全防呆：防範用家不小心揀錯日期範圍
        if (range === 'custom_range' && new Date(endDate) < new Date(startDate)) {
            alert('❌ 錯誤：結束日期不能早於開始日期！');
            syncStatus.innerText = "⚠️ 日期設定錯誤";
            syncStatus.style.color = "var(--status-danger)";
            return;
        }

        // 條件過濾渲染
        if (range === 'today') {
            document.getElementById('stat-revenue').innerText = "$0.00";
            document.getElementById('stat-orders').innerText = "0 筆";
            document.getElementById('stat-items').innerText = "0 件";
            document.getElementById('chart-title').innerText = "📊 今日實時每小時營收走勢 (HKD)";
            for(let i=1; i<=7; i++) { document.getElementById('bar-'+i).style.height = "5px"; document.getElementById('val-'+i).innerText = "$0"; }
            document.getElementById('report-tbody').innerHTML = '<tr><td colspan="5" style="text-align:center; color:var(--text-muted); padding:30px;">☕ 今日暫無交易數據。</td></tr>';
        } else if (range === 'by_month' && (year !== '2026' || month !== '06') || (brand === 'Canon' && range === 'by_month')) {
            document.getElementById('stat-revenue').innerText = "$0.00";
            document.getElementById('stat-orders').innerText = "0 筆";
            document.getElementById('stat-items').innerText = "0 件";
            document.getElementById('chart-title').innerText = `📊 篩選報告：${year}年 ${month}月 營收走勢 (HKD)`;
            for(let i=1; i<=7; i++) { document.getElementById('bar-'+i).style.height = "5px"; document.getElementById('val-'+i).innerText = "$0"; }
            document.getElementById('report-tbody').innerHTML = '<tr><td colspan="5" style="text-align:center; color:var(--text-muted); padding:30px;">📭 該月份暫無歷史錄入交易。</td></tr>';
        } else if (brand === 'Sony') {
            document.getElementById('stat-revenue').innerText = "$18,000.00";
            document.getElementById('stat-orders').innerText = "1 筆";
            document.getElementById('stat-items').innerText = "1 件";
            document.getElementById('bar-1').style.height = "110px"; document.getElementById('val-1').innerText = "$18,000";
            document.getElementById('bar-3').style.height = "5px"; document.getElementById('val-3').innerText = "$0";
            document.getElementById('report-tbody').innerHTML = `<tr><td><strong>#1</strong></td><td>Sony Alpha 7 IV</td><td><span class="status-badge" style="background: rgba(0, 122, 255, 0.1); color: var(--accent-blue);">Sony</span></td><td><strong>1 件</strong></td><td style="text-align: right; font-weight: 700; color: #fff;">$18,000.00</td></tr>`;
        } else {
            document.getElementById('stat-revenue').innerText = "$35,200.00";
            document.getElementById('stat-orders').innerText = "2 筆";
            document.getElementById('stat-items').innerText = "2 件";
            document.getElementById('chart-title').innerText = range === 'custom_range' ? `📊 自訂範圍 (${startDate} 至 ${endDate}) 營收走勢 (HKD)` : "📊 最近 7 天之每日營收走勢 (HKD)";
            document.getElementById('bar-1').style.height = "95px"; document.getElementById('val-1').innerText = "$18,000";
            document.getElementById('bar-3').style.height = "90px"; document.getElementById('val-3').innerText = "$17,200";
            document.getElementById('report-tbody').innerHTML = `
                <tr><td><strong>#1</strong></td><td>Sony Alpha 7 IV</td><td><span class="status-badge" style="background: rgba(0, 122, 255, 0.1); color: var(--accent-blue);">Sony</span></td><td><strong>1 件</strong></td><td style="text-align: right; font-weight: 700; color: #fff;">$18,000.00</td></tr>
                <tr><td><strong>#2</strong></td><td>Canon RF 50mm f/1.2L USM</td><td><span class="status-badge" style="background: rgba(255, 149, 0, 0.1); color: #ff9500;">Canon</span></td><td><strong>1 件</strong></td><td style="text-align: right; font-weight: 700; color: #fff;">$17,200.00</td></tr>`;
        }

        syncStatus.innerText = "● 數據已實時與 DB 同步";
        syncStatus.style.color = "var(--status-shipped)";
        syncStatus.style.background = "rgba(52, 199, 89, 0.08)";
    }, 400);
}
</script>