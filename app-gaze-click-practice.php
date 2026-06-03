<?php
/**
 * Gaze click practice prototype.
 *
 * @package Therabby
 */
?>

<section class="gaze-click-app" id="gaze-click-practice-app" data-gaze-click-app>
	<div class="gaze-click-app-header">
		<div>
			<p class="portfolio-kicker">Browser Prototype</p>
			<h2>視線クリック練習 v0.1</h2>
			<p>実視線推定は未実装です。マウス・タッチ・キーボードを代替入力として、注視時間、反応時間、中心誤差、正誤を記録します。</p>
		</div>
		<div class="gaze-click-app-actions">
			<button class="portfolio-button portfolio-button-primary" type="button" data-gaze-start>開始</button>
			<button class="portfolio-button" type="button" data-gaze-reset>リセット</button>
			<button class="portfolio-button" type="button" data-gaze-export disabled>CSV出力</button>
		</div>
	</div>

	<div class="gaze-click-settings" aria-label="課題条件">
		<label>
			<span>入力方法</span>
			<select data-gaze-input>
				<option value="mouse">マウス</option>
				<option value="touch">タッチ</option>
				<option value="keyboard">キーボード</option>
			</select>
		</label>
		<label>
			<span>試行数</span>
			<select data-gaze-trials>
				<option value="6">6</option>
				<option value="8" selected>8</option>
				<option value="10">10</option>
			</select>
		</label>
		<label>
			<span>ターゲットサイズ</span>
			<select data-gaze-size>
				<option value="44">小 44px</option>
				<option value="56" selected>中 56px</option>
				<option value="72">大 72px</option>
			</select>
		</label>
		<label>
			<span>必要注視時間</span>
			<select data-gaze-dwell>
				<option value="300">300ms</option>
				<option value="600" selected>600ms</option>
				<option value="900">900ms</option>
			</select>
		</label>
	</div>

	<div class="gaze-click-stage" data-gaze-stage role="button" tabindex="0" aria-label="視線クリック練習の実施領域">
		<div class="gaze-click-target" data-gaze-target aria-hidden="true">
			<span></span>
		</div>
		<p class="gaze-click-stage-message" data-gaze-message>条件を確認して開始してください。</p>
	</div>

	<div class="gaze-click-stats" aria-live="polite">
		<div>
			<span>試行</span>
			<strong data-gaze-trial>—</strong>
		</div>
		<div>
			<span>成功</span>
			<strong data-gaze-hit-rate>—</strong>
		</div>
		<div>
			<span>平均反応時間</span>
			<strong data-gaze-rt>—</strong>
		</div>
		<div>
			<span>平均中心誤差</span>
			<strong data-gaze-error>—</strong>
		</div>
	</div>

	<div class="gaze-click-log" aria-label="直近の試行ログ">
		<div class="gaze-click-log-head">
			<strong>試行ログ</strong>
			<span>CSVには試行条件、タイムスタンプ、位置、反応時間、中心誤差、判定を出力します。</span>
		</div>
		<table>
			<thead>
				<tr>
					<th>試行</th>
					<th>位置</th>
					<th>反応</th>
					<th>誤差</th>
					<th>判定</th>
				</tr>
			</thead>
			<tbody data-gaze-log>
				<tr><td colspan="5">まだ記録はありません。</td></tr>
			</tbody>
		</table>
	</div>
</section>

<script>
	(function () {
		const root = document.querySelector("[data-gaze-click-app]");
		if (!root) {
			return;
		}

		const ui = {
			start: root.querySelector("[data-gaze-start]"),
			reset: root.querySelector("[data-gaze-reset]"),
			export: root.querySelector("[data-gaze-export]"),
			input: root.querySelector("[data-gaze-input]"),
			trials: root.querySelector("[data-gaze-trials]"),
			size: root.querySelector("[data-gaze-size]"),
			dwell: root.querySelector("[data-gaze-dwell]"),
			stage: root.querySelector("[data-gaze-stage]"),
			target: root.querySelector("[data-gaze-target]"),
			message: root.querySelector("[data-gaze-message]"),
			trial: root.querySelector("[data-gaze-trial]"),
			hitRate: root.querySelector("[data-gaze-hit-rate]"),
			rt: root.querySelector("[data-gaze-rt]"),
			error: root.querySelector("[data-gaze-error]"),
			log: root.querySelector("[data-gaze-log]"),
		};

		const positions = [
			{ x: 0.22, y: 0.28 },
			{ x: 0.76, y: 0.30 },
			{ x: 0.50, y: 0.52 },
			{ x: 0.18, y: 0.70 },
			{ x: 0.82, y: 0.72 },
			{ x: 0.36, y: 0.38 },
			{ x: 0.64, y: 0.64 },
			{ x: 0.50, y: 0.24 },
			{ x: 0.28, y: 0.56 },
			{ x: 0.72, y: 0.48 },
		];

		const state = {
			active: false,
			trialIndex: 0,
			onset: 0,
			sessionStartedAt: "",
			results: [],
			settings: {},
		};

		function readSettings() {
			return {
				inputMethod: ui.input.value,
				trialCount: Number(ui.trials.value),
				targetSizePx: Number(ui.size.value),
				dwellRequiredMs: Number(ui.dwell.value),
			};
		}

		function setMessage(value) {
			ui.message.textContent = value;
		}

		function setTargetVisible(visible) {
			ui.target.style.display = visible ? "grid" : "none";
		}

		function resetApp() {
			state.active = false;
			state.trialIndex = 0;
			state.onset = 0;
			state.sessionStartedAt = "";
			state.results = [];
			state.settings = readSettings();
			setTargetVisible(false);
			ui.start.disabled = false;
			ui.export.disabled = true;
			ui.trial.textContent = "—";
			ui.hitRate.textContent = "—";
			ui.rt.textContent = "—";
			ui.error.textContent = "—";
			ui.log.innerHTML = '<tr><td colspan="5">まだ記録はありません。</td></tr>';
			setMessage("条件を確認して開始してください。");
		}

		function placeTarget() {
			const position = positions[state.trialIndex % positions.length];
			const size = state.settings.targetSizePx;

			ui.target.style.width = `${size}px`;
			ui.target.style.height = `${size}px`;
			ui.target.style.left = `${position.x * 100}%`;
			ui.target.style.top = `${position.y * 100}%`;
			ui.target.dataset.x = String(position.x);
			ui.target.dataset.y = String(position.y);
			setTargetVisible(true);
			state.onset = performance.now();
			state.active = true;
			ui.trial.textContent = `${state.trialIndex + 1} / ${state.settings.trialCount}`;
			setMessage(`ターゲットを見つけ、${state.settings.dwellRequiredMs}ms程度待ってから選択してください。`);
			ui.stage.focus({ preventScroll: true });
		}

		function startApp() {
			resetApp();
			state.settings = readSettings();
			state.sessionStartedAt = new Date().toISOString();
			ui.start.disabled = true;
			placeTarget();
		}

		function currentCenter() {
			const rect = ui.stage.getBoundingClientRect();
			const x = Number(ui.target.dataset.x);
			const y = Number(ui.target.dataset.y);

			return {
				x: rect.left + rect.width * x,
				y: rect.top + rect.height * y,
				relativeX: x,
				relativeY: y,
			};
		}

		function recordResponse(clientX, clientY, inputType) {
			if (!state.active) {
				return;
			}

			const now = performance.now();
			const center = currentCenter();
			const dx = clientX - center.x;
			const dy = clientY - center.y;
			const errorPx = Math.round(Math.sqrt(dx * dx + dy * dy));
			const rt = Math.round(now - state.onset);
			const hitRadius = state.settings.targetSizePx / 2;
			const withinTarget = errorPx <= hitRadius;
			const dwellMet = rt >= state.settings.dwellRequiredMs;
			const status = withinTarget && dwellMet ? "hit" : withinTarget ? "too_early" : "miss";

			state.results.push({
				session_started_at: state.sessionStartedAt,
				recorded_at: new Date().toISOString(),
				trial_id: state.trialIndex + 1,
				input_method: state.settings.inputMethod,
				input_type: inputType,
				target_x_percent: Math.round(center.relativeX * 100),
				target_y_percent: Math.round(center.relativeY * 100),
				target_size_px: state.settings.targetSizePx,
				dwell_required_ms: state.settings.dwellRequiredMs,
				reaction_time_ms: rt,
				center_error_px: errorPx,
				within_target: withinTarget ? 1 : 0,
				dwell_met: dwellMet ? 1 : 0,
				status: status,
			});

			state.active = false;
			setTargetVisible(false);
			renderSummary();
			renderLog();
			state.trialIndex += 1;

			if (state.trialIndex >= state.settings.trialCount) {
				finishApp();
				return;
			}

			setMessage(statusLabel(status) + "。次の試行に進みます。");
			window.setTimeout(placeTarget, 600);
		}

		function finishApp() {
			ui.start.disabled = false;
			ui.export.disabled = state.results.length === 0;
			setMessage("終了しました。必要に応じてCSVを出力してください。");
		}

		function statusLabel(status) {
			if (status === "hit") {
				return "成功";
			}
			if (status === "too_early") {
				return "早すぎ";
			}
			return "ミス";
		}

		function renderSummary() {
			const hits = state.results.filter((row) => row.status === "hit").length;
			const averageRt = Math.round(state.results.reduce((sum, row) => sum + row.reaction_time_ms, 0) / state.results.length);
			const averageError = Math.round(state.results.reduce((sum, row) => sum + row.center_error_px, 0) / state.results.length);

			ui.hitRate.textContent = `${hits} / ${state.results.length}`;
			ui.rt.textContent = `${averageRt} ms`;
			ui.error.textContent = `${averageError} px`;
		}

		function renderLog() {
			ui.log.innerHTML = state.results.slice(-6).map((row) => {
				return `<tr>
					<td>${row.trial_id}</td>
					<td>${row.target_x_percent}%, ${row.target_y_percent}%</td>
					<td>${row.reaction_time_ms}ms</td>
					<td>${row.center_error_px}px</td>
					<td>${statusLabel(row.status)}</td>
				</tr>`;
			}).join("");
		}

		function csvCell(value) {
			return `"${String(value).replace(/"/g, '""')}"`;
		}

		function exportCsv() {
			if (state.results.length === 0) {
				return;
			}

			const columns = [
				"session_started_at",
				"recorded_at",
				"trial_id",
				"input_method",
				"input_type",
				"target_x_percent",
				"target_y_percent",
				"target_size_px",
				"dwell_required_ms",
				"reaction_time_ms",
				"center_error_px",
				"within_target",
				"dwell_met",
				"status",
			];
			const rows = [columns.join(",")].concat(
				state.results.map((row) => columns.map((column) => csvCell(row[column])).join(","))
			);
			const blob = new Blob([rows.join("\n")], { type: "text/csv;charset=utf-8" });
			const link = document.createElement("a");

			link.href = URL.createObjectURL(blob);
			link.download = `gaze-click-practice-${new Date().toISOString().replace(/[:.]/g, "-")}.csv`;
			link.click();
			URL.revokeObjectURL(link.href);
		}

		ui.start.addEventListener("click", startApp);
		ui.reset.addEventListener("click", resetApp);
		ui.export.addEventListener("click", exportCsv);
		ui.stage.addEventListener("pointerdown", function (event) {
			event.preventDefault();
			recordResponse(event.clientX, event.clientY, event.pointerType || state.settings.inputMethod);
		});
		ui.stage.addEventListener("keydown", function (event) {
			if (event.key !== "Enter" && event.key !== " ") {
				return;
			}

			const center = currentCenter();
			event.preventDefault();
			recordResponse(center.x, center.y, "keyboard");
		});

		resetApp();
	}());
</script>
