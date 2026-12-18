const THEMES = {
  harbor: ["#d5e1ee", "#f5f8fb", "#1f6feb", "#1c2836"],
  slate: ["#e4e7ec", "#f7f7f8", "#2c4a6e", "#1a1d21"],
  midnight: ["#070b12", "#101722", "#8eb6ff", "#e7eef8"],
  abyss: ["#000000", "#0c0c0f", "#9ec1ff", "#f3f3f5"],
  crimson: ["#efe6e8", "#fbf7f8", "#be123c", "#241418"],
  iris: ["#e4e4f2", "#f7f7fc", "#5b4dff", "#1c1b2e"],
  dusk: ["#0b0912", "#151226", "#c4b8ff", "#f3f0ff"],
};
const THEME_NAMES = {
  harbor: "Harbor", slate: "Slate", midnight: "Midnight", abyss: "Abyss",
  crimson: "Crimson", iris: "Iris", dusk: "Dusk", custom: "Custom",
};
const THEME_KEYS = [
  ["canvas", "Page"], ["shell", "Window"], ["sidebar", "Sidebar"], ["list", "Story list"],
  ["reader", "Article"], ["ink", "Text"], ["muted", "Quiet text"], ["faint", "Faint text"],
  ["line", "Lines"], ["line_strong", "Strong lines"], ["accent", "Accent"], ["on_accent", "Text on accent"],
  ["accent_soft", "Accent wash"], ["accent_soft_ink", "Wash text"], ["danger", "Danger"],
  ["on_danger", "Text on danger"], ["input", "Boxes"], ["code", "Code"], ["thumb", "Picture fill"],
];
const THEME_TOKENS = {
  harbor: { canvas:"#d5e1ee", shell:"#f5f8fb", sidebar:"#f2f6fa", list:"#f7f9fc", reader:"#fbfcfe", ink:"#1c2836", muted:"#5c6d82", faint:"#8b9aab", line:"#e2e9f1", line_strong:"#d3deea", accent:"#1f6feb", on_accent:"#ffffff", accent_soft:"#e5f0ff", accent_soft_ink:"#1a4fad", danger:"#be123c", on_danger:"#ffffff", input:"#ffffff", code:"#eef3f8", thumb:"#c5d3e4" },
  slate: { canvas:"#e4e7ec", shell:"#f7f7f8", sidebar:"#f3f4f6", list:"#fafafa", reader:"#ffffff", ink:"#1a1d21", muted:"#5c6570", faint:"#8b939e", line:"#e4e6ea", line_strong:"#d5d8de", accent:"#2c4a6e", on_accent:"#ffffff", accent_soft:"#e7eef6", accent_soft_ink:"#243e5c", danger:"#9f1239", on_danger:"#ffffff", input:"#ffffff", code:"#f0f2f4", thumb:"#cfd4db" },
  midnight: { canvas:"#070b12", shell:"#101722", sidebar:"#0d141e", list:"#101826", reader:"#121b28", ink:"#e7eef8", muted:"#93a4ba", faint:"#6d7f96", line:"#223044", line_strong:"#2c3e56", accent:"#8eb6ff", on_accent:"#071018", accent_soft:"#1a2c48", accent_soft_ink:"#d5e4ff", danger:"#fb7185", on_danger:"#2a0610", input:"#0d1522", code:"#0c1420", thumb:"#2a3b52" },
  abyss: { canvas:"#000000", shell:"#0c0c0f", sidebar:"#08080a", list:"#101014", reader:"#121216", ink:"#f3f3f5", muted:"#a1a1aa", faint:"#71717a", line:"#24242a", line_strong:"#32323a", accent:"#9ec1ff", on_accent:"#071018", accent_soft:"#182033", accent_soft_ink:"#dbe7ff", danger:"#fb7185", on_danger:"#2a0610", input:"#141418", code:"#18181c", thumb:"#2a2a32" },
  crimson: { canvas:"#efe6e8", shell:"#fbf7f8", sidebar:"#f7f2f3", list:"#fcf9f9", reader:"#fffdfd", ink:"#241418", muted:"#6e5860", faint:"#9a838a", line:"#eadfe2", line_strong:"#dccfd3", accent:"#be123c", on_accent:"#ffffff", accent_soft:"#fde8ec", accent_soft_ink:"#9f1239", danger:"#9f1239", on_danger:"#ffffff", input:"#ffffff", code:"#f8f1f2", thumb:"#e4d2d6" },
  iris: { canvas:"#e4e4f2", shell:"#f7f7fc", sidebar:"#f3f3fa", list:"#f8f8fd", reader:"#fcfcff", ink:"#1c1b2e", muted:"#5e5c78", faint:"#8d8ba6", line:"#e4e3f0", line_strong:"#d4d3e6", accent:"#5b4dff", on_accent:"#ffffff", accent_soft:"#ecebff", accent_soft_ink:"#3d32c2", danger:"#be123c", on_danger:"#ffffff", input:"#ffffff", code:"#f1f0fa", thumb:"#d5d4ea" },
  dusk: { canvas:"#0b0912", shell:"#151226", sidebar:"#110e20", list:"#17132a", reader:"#1a1630", ink:"#f3f0ff", muted:"#b7b0d4", faint:"#847eaa", line:"#2c2748", line_strong:"#3a3460", accent:"#c4b8ff", on_accent:"#140f24", accent_soft:"#2a2550", accent_soft_ink:"#e4dcff", danger:"#fda4af", on_danger:"#2a0610", input:"#120f22", code:"#120f22", thumb:"#3a3460" },
};
const CSS_VARS = { canvas:"--canvas", shell:"--shell", sidebar:"--sidebar", list:"--list", reader:"--reader", ink:"--ink", muted:"--muted", faint:"--faint", line:"--line", line_strong:"--line-strong", accent:"--accent", on_accent:"--on-accent", accent_soft:"--accent-soft", accent_soft_ink:"--accent-soft-ink", danger:"--danger", on_danger:"--on-danger", input:"--input", code:"--code", thumb:"--thumb" };
const MODES = [
  ["list", "List", "Stories in a list. The article stays in the right column."],
  ["compact", "Compact", "Short rows, and a tighter article with the picture hidden."],
  ["card", "Cards", "Stories as cards. The article is a plain page, not a serif one."],
  ["magazine", "Magazine", "A featured story, and a large serif article in the right column."],
  ["inline", "Inline", "The right column hides. The article opens under the story you click. Click that story again to close it."],
];
const TAG_COLORS = ["#1f6feb", "#52627a", "#5b4dff", "#0f766e", "#7c3aed", "#be123c", "#167a45", "#1c2836"];
const KEEPS = [
  ["", "Use the site default"],
  ["25", "25 stories"],
  ["50", "50 stories"],
  ["100", "100 stories"],
  ["200", "200 stories"],
  ["500", "500 stories"],
  ["1000", "1,000 stories"],
  ["0", "No limit"],
];
const INTERVALS = [
  [0, "Use the site default"],
  [15, "Every 15 minutes"],
  [30, "Every 30 minutes"],
  [60, "Every hour"],
  [180, "Every 3 hours"],
  [360, "Every 6 hours"],
  [720, "Every 12 hours"],
  [1440, "Once a day"],
];

const I = {
  search: '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.2-3.2"/>',
  inbox: '<path d="M3 13 6 4h12l3 9"/><path d="M3 13h5l1 3h6l1-3h5v7H3z"/>',
  dot: '<circle cx="12" cy="12" r="4" fill="currentColor" stroke="none"/>',
  star: '<path d="m12 3 2.4 5.4L20 9.2l-4 3.9.9 5.9L12 16.3 7.1 19l.9-5.9-4-3.9 5.6-.8z"/>',
  later: '<path d="M6 4h12v16l-6-3-6 3z"/>',
  list: '<path d="M8 6h12M8 12h12M8 18h12"/><circle cx="4.5" cy="6" r="1" fill="currentColor" stroke="none"/><circle cx="4.5" cy="12" r="1" fill="currentColor" stroke="none"/><circle cx="4.5" cy="18" r="1" fill="currentColor" stroke="none"/>',
  compact: '<path d="M4 7h16M4 12h16M4 17h16"/>',
  card: '<rect x="4" y="5" width="16" height="14" rx="2"/><path d="M4 10h16"/>',
  magazine: '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 12h18M12 12v8"/>',
  inline: '<path d="M4 5h16M4 9h10"/><rect x="4" y="12" width="16" height="7" rx="1.5"/>',
  all: '<path d="M4 6h16M4 12h16M4 18h10"/>',
  trash: '<path d="M4 7h16"/><path d="M9 7V5h6v2"/><path d="M7 7l1 13h8l1-13"/>',
  folder: '<path d="M3 7h6l2 2h10v9H3z"/>',
  hash: '<path d="M9 4 7 20M17 4l-2 16M4 9h16M3 15h16"/>',
  plus: '<path d="M12 5v14M5 12h14"/>',
  refresh: '<path d="M20 12a8 8 0 1 1-2.2-5.5"/><path d="M20 4v6h-6"/>',
  check: '<path d="m5 12 5 5L20 7"/>',
  settings: '<circle cx="12" cy="12" r="3"/><path d="M12 3v2M12 19v2M3 12h2M19 12h2M5.6 5.6l1.4 1.4M17 17l1.4 1.4M18.4 5.6 17 7M7 17l-1.4 1.4"/>',
  bell: '<path d="M6 16V11a6 6 0 1 1 12 0v5l1 2H5z"/><path d="M10 19a2 2 0 0 0 4 0"/>',
  logout: '<path d="M10 7V5H5v14h5v-2"/><path d="M10 12h10M16 8l4 4-4 4"/>',
  menu: '<path d="M4 7h16M4 12h16M4 17h16"/>',
  back: '<path d="M15 6 9 12l6 6"/>',
  x: '<path d="M6 6l12 12M18 6 6 18"/>',
  more: '<circle cx="6" cy="12" r="1" fill="currentColor"/><circle cx="12" cy="12" r="1" fill="currentColor"/><circle cx="18" cy="12" r="1" fill="currentColor"/>',
  grip: '<path d="M9 6h.01M9 12h.01M9 18h.01M15 6h.01M15 12h.01M15 18h.01"/>',
  headphones: '<path d="M4 13a8 8 0 0 1 16 0"/><path d="M4 13v5a2 2 0 0 0 2 2h1v-7H6a2 2 0 0 0-2 2zm16 0v5a2 2 0 0 1-2 2h-1v-7h1a2 2 0 0 1 2 2z"/>',
  play: '<path d="m9 7 8 5-8 5z"/>',
  external: '<path d="M14 5h5v5"/><path d="M19 5 10 14"/><path d="M17 13v5H6V7h5"/>',
  link: '<path d="M10 13a5 5 0 0 0 7 0l2-2a5 5 0 0 0-7-7l-1 1"/><path d="M14 11a5 5 0 0 0-7 0l-2 2a5 5 0 0 0 7 7l1-1"/>',
  chev: '<path d="m9 6 6 6-6 6"/>',
  download: '<path d="M12 4v10"/><path d="m8 10 4 4 4-4"/><path d="M5 19h14"/>',
  upload: '<path d="M12 16V6"/><path d="m8 10 4-4 4 4"/><path d="M5 19h14"/>',
  user: '<circle cx="12" cy="8" r="3"/><path d="M5 19c1.5-3 3.8-4.5 7-4.5S17.5 16 19 19"/>',
  keyboard: '<rect x="3" y="6" width="18" height="12" rx="2"/><path d="M7 10h.01M11 10h2M16 10h.01M8 14h8"/>',
  filter: '<path d="M4 5h16l-6 7v6l-4 2v-8z"/>',
};

const state = {
  user: null, csrf: "", folders: [], feeds: [], tags: [], rules: [], filters: [],
  searches: [], removed: [], counts: {}, feedUnread: {}, tagCounts: {}, notes: 0,
  settings: {}, view: { kind: "unread", q: "" }, sort: "newest", mode: "list",
  articles: [], total: 0, selected: null, current: null, pane: "list",
  collapsed: {}, site: "FeedCove", preview: false, demo: null, reg: false, version: "",
  trashOpen: false, trashStories: [], trashStoryTotal: 0, trashLoaded: false,
};
let loadToken = 0;
let trashToken = 0;
let repaintSettings = null;
try { state.trashOpen = localStorage.getItem("cove-trash-open") === "1"; } catch { /* keep closed */ }

function h(tag, attrs = {}, children = []) {
  const n = document.createElement(tag);
  for (const [k, v] of Object.entries(attrs || {})) {
    if (v == null || v === false) continue;
    if (k === "class") n.className = v;
    else if (k.startsWith("on") && typeof v === "function") n.addEventListener(k.slice(2).toLowerCase(), v);
    else if (v === true) n.setAttribute(k, "");
    else n.setAttribute(k, String(v));
  }
  for (const c of [children].flat(2)) {
    if (c == null || c === false) continue;
    n.append(c.nodeType ? c : document.createTextNode(String(c)));
  }
  return n;
}
function icon(name) {
  const s = document.createElementNS("http://www.w3.org/2000/svg", "svg");
  s.setAttribute("viewBox", "0 0 24 24");
  s.setAttribute("class", "ico");
  s.setAttribute("aria-hidden", "true");
  s.innerHTML = I[name] || "";
  return s;
}
function toast(msg, bad = false) {
  const el = h("div", { class: "toast" + (bad ? " bad" : "") }, [msg]);
  document.getElementById("toasts").append(el);
  setTimeout(() => el.remove(), bad ? 14000 : 4600);
}
async function api(method, path, body, form = false) {
  const opt = { method, credentials: "same-origin", headers: {} };
  if (state.csrf && method !== "GET") opt.headers["X-FeedCove-CSRF"] = state.csrf;
  if (form) opt.body = body;
  else if (body != null) {
    opt.headers["Content-Type"] = "application/json";
    opt.body = JSON.stringify(body);
  }
  const res = await fetch(path, opt);
  if (path.endsWith("/opml") && method === "GET") return res;
  const text = await res.text();
  let data = {};
  try { data = text ? JSON.parse(text) : {}; }
  catch {
    data = { ok: false, error: serverAnswer(res.status, text) };
  }
  if (data && data.ok === false) throw new Error(data.error || "The server could not do that.");
  if (!res.ok) throw new Error((data && data.error) || serverAnswer(res.status, text));
  return data;
}
function serverAnswer(status, text) {
  const title = ((text.match(/<title[^>]*>([^<]*)<\/title>/i) || [])[1] || "").replace(/\s+/g, " ").trim();
  const head = ((text.match(/<h1[^>]*>([^<]*)<\/h1>/i) || [])[1] || "").replace(/\s+/g, " ").trim();
  const plain = text.replace(/<script[\s\S]*?<\/script>/gi, " ").replace(/<[^>]+>/g, " ").replace(/\s+/g, " ").trim();
  const named = [...new Set([title, head].filter(Boolean))];
  let body = named.join(". ");
  if (plain && !named.includes(plain)) body = body ? body + ". " + plain : plain;
  body = body.slice(0, 500);
  return "HTTP " + status + (body ? ": " + body : ": empty answer");
}
async function sendFileInPieces(path, file) {
  const text = await file.text();
  if (!text.trim()) throw new Error("That file is empty.");
  const size = 3000;
  const parts = Math.ceil(text.length / size);
  const bytes = new Uint8Array(8);
  crypto.getRandomValues(bytes);
  const token = [...bytes].map((b) => b.toString(16).padStart(2, "0")).join("");
  let last = null;
  for (let i = 0; i < parts; i++) {
    last = await api("POST", path, { token, part: i + 1, parts, chunk: text.slice(i * size, i * size + size) });
  }
  return last;
}
function lum(hex) {
  const n = parseInt(String(hex || "#000").slice(1), 16);
  return ((((n >> 16) & 255) * 299) + (((n >> 8) & 255) * 587) + ((n & 255) * 114)) / 1000;
}
function customCss(colors) {
  const dark = lum(colors.canvas) < 90;
  let css = `[data-theme="custom"]{color-scheme:${dark ? "dark" : "light"};`;
  for (const [key, name] of Object.entries(CSS_VARS)) {
    if (/^#[0-9a-f]{6}$/i.test(colors[key] || "")) css += name + ":" + colors[key] + ";";
  }
  css += `--shadow:${dark ? "0 24px 60px rgba(0,0,0,.45)" : "0 24px 60px rgba(28,52,84,.14)"};`;
  css += `--ok:${dark ? "#86efac" : "#167a45"};}`;
  return css;
}
function applyTheme(name, colors) {
  const theme = name === "custom" || THEMES[name] ? name : "harbor";
  const palette = colors || state.user?.theme_colors || null;
  document.documentElement.setAttribute("data-theme", theme);
  let tag = document.getElementById("cove-custom-style");
  if (!tag) {
    tag = document.createElement("style");
    tag.id = "cove-custom-style";
    document.head.appendChild(tag);
  }
  tag.textContent = theme === "custom" && palette ? customCss(palette) : "";
  try {
    localStorage.setItem("cove-theme", theme);
    if (palette) localStorage.setItem("cove-custom", JSON.stringify(palette));
  } catch { /* ignore */ }
}
const FONT_SIZES = [
  ["smaller", "Smaller", 14],
  ["small", "Small", 18],
  ["normal", "Normal", 22],
  ["large", "Large", 28],
  ["larger", "Larger", 34],
];
function applyFont(size) {
  const id = FONT_SIZES.some(([key]) => key === size) ? size : "normal";
  document.documentElement.setAttribute("data-font", id);
}
function fontSizeButtons() {
  const current = state.user?.font_size || "normal";
  return h("div", { class: "font-sizes", role: "group", "aria-label": "Text size" }, FONT_SIZES.map(([id, label, px]) => h("button", {
    type: "button",
    class: "font-size-btn" + (current === id ? " on" : ""),
    "data-size": id,
    title: label,
    "aria-label": label + " text",
    onclick: () => setFontSize(id),
  }, [
    h("span", { class: "font-size-a", style: "font-size:" + px + "px" }, ["A"]),
    h("span", { class: "font-size-label" }, [label]),
  ])));
}
async function setFontSize(id) {
  applyFont(id);
  if (state.user) state.user.font_size = id;
  document.querySelectorAll(".font-size-btn").forEach((btn) => btn.classList.toggle("on", btn.dataset.size === id));
  try {
    const data = await api("PATCH", "/api/me", { font_size: id });
    state.user = data.user;
    applyFont(state.user.font_size);
    repaintSettings?.();
  } catch (err) { toast(err.message, true); }
}
function ago(sql) {
  if (!sql) return "";
  const t = Date.parse(String(sql).replace(" ", "T") + "Z");
  if (Number.isNaN(t)) return "";
  const s = Math.max(0, (Date.now() - t) / 1000);
  if (s < 90) return "just now";
  if (s < 3600) return Math.round(s / 60) + "m";
  if (s < 86400) return Math.round(s / 3600) + "h";
  if (s < 86400 * 14) return Math.round(s / 86400) + "d";
  return new Date(t).toLocaleDateString(undefined, { month: "short", day: "numeric", year: "numeric" });
}
function storyStamp(sql) {
  if (!sql) return null;
  const raw = String(sql);
  const t = Date.parse(raw.includes("T") ? raw : raw.replace(" ", "T") + "Z");
  return Number.isNaN(t) ? null : t;
}
function storyGroup(sql) {
  const t = storyStamp(sql);
  if (t == null) return { key: "older", label: "Older" };
  const when = new Date(t);
  const now = new Date();
  const startToday = new Date(now.getFullYear(), now.getMonth(), now.getDate()).getTime();
  const startStory = new Date(when.getFullYear(), when.getMonth(), when.getDate()).getTime();
  let age = Math.round((startToday - startStory) / 86400000);
  if (age < 0) age = 0;
  if (age <= 6) {
    return { key: "day-" + startStory, label: when.toLocaleDateString(undefined, { weekday: "long" }) };
  }
  const mondayOffset = (now.getDay() + 6) % 7;
  const thisWeek = startToday - mondayOffset * 86400000;
  const lastWeek = thisWeek - 7 * 86400000;
  if (startStory >= lastWeek && startStory < thisWeek) return { key: "last-week", label: "Last Week" };
  const thisMonth = new Date(now.getFullYear(), now.getMonth(), 1).getTime();
  if (startStory >= thisMonth) return { key: "this-month", label: "This Month" };
  const lastMonth = new Date(now.getFullYear(), now.getMonth() - 1, 1).getTime();
  if (startStory >= lastMonth) return { key: "last-month", label: "Last Month" };
  return { key: "older", label: "Older" };
}
function hue(str) {
  let n = 0;
  for (const c of String(str)) n = (n * 33 + c.charCodeAt(0)) >>> 0;
  return ["#1f6feb", "#3d5a80", "#5b4dff", "#0f6e6e", "#7a4e8a", "#8a3a4a", "#2f5d50", "#3e4c5e"][n % 8];
}
function letter(str) { return (String(str || "?").trim()[0] || "?").toUpperCase(); }
function adopt(data) {
  if (data.user) state.user = data.user;
  if (data.csrf) state.csrf = data.csrf;
  if (data.site_name) state.site = data.site_name;
  state.folders = data.folders || state.folders;
  state.feeds = data.feeds || [];
  state.tags = data.tags || [];
  state.rules = data.rules || [];
  state.filters = data.filters || [];
  state.searches = data.searches || [];
  state.removed = data.removed_feeds || [];
  if (data.settings) state.settings = data.settings;
  if (data.counts) state.counts = data.counts;
  if (data.feed_unread) state.feedUnread = data.feed_unread;
  if (data.tag_counts) state.tagCounts = data.tag_counts;
  if ("notifications" in data) state.notes = data.notifications;
  if (state.user) {
    state.sort = state.user.sort || "newest";
    state.mode = state.user.list_mode || "list";
    applyTheme(state.user.theme || "harbor", state.user.theme_colors);
    applyFont(state.user.font_size || "normal");
  }
}
function unreadOf(feedId) { return Number(state.feedUnread[feedId] || state.feedUnread[String(feedId)] || 0); }
function folderUnread(id) {
  let n = 0;
  for (const f of state.feeds) if (f.folder_id === id) n += unreadOf(f.id);
  for (const c of state.folders) if (c.parent_id === id) n += folderUnread(c.id);
  return n;
}
function viewTitle() {
  const v = state.view;
  if (v.q) return "Search";
  if (v.kind === "unread") return "Unread";
  if (v.kind === "all") return "All";
  if (v.kind === "starred") return "Starred";
  if (v.kind === "later") return "Read later";
  if (v.kind === "trash") return "Trash";
  if (v.kind === "feed") return state.feeds.find((f) => f.id === v.feed_id)?.title || "Feed";
  if (v.kind === "folder") return state.folders.find((f) => f.id === v.folder_id)?.name || "Folder";
  if (v.kind === "tag") return state.tags.find((t) => t.id === v.tag_id)?.name || "Tag";
  return "Stories";
}
function viewCount() {
  if (state.view.q) return state.total;
  const c = state.counts || {};
  if (state.view.kind === "unread") return c.unread || 0;
  if (state.view.kind === "all") return c.all || 0;
  if (state.view.kind === "starred") return c.starred || 0;
  if (state.view.kind === "later") return c.later || 0;
  if (state.view.kind === "trash") return c.trash || 0;
  if (state.view.kind === "feed") return unreadOf(state.view.feed_id);
  if (state.view.kind === "folder") return folderUnread(state.view.folder_id);
  if (state.view.kind === "tag") return Number(state.tagCounts[state.view.tag_id] || 0);
  return state.total;
}

function closeModal() {
  document.getElementById("modal-root").replaceChildren();
  repaintSettings = null;
}
function modal(title, node, wide = false) {
  const sheet = h("div", { class: "modal" + (wide ? " wide" : ""), role: "dialog" }, [
    h("header", {}, [h("h2", {}, [title]), h("button", { class: "icon-btn", onclick: closeModal, "aria-label": "Close" }, [icon("x")])]),
    h("div", { class: "modal-body" }, [node]),
  ]);
  const scrim = h("div", { class: "scrim", onclick: (e) => { if (e.target === scrim) closeModal(); } }, [sheet]);
  document.getElementById("modal-root").replaceChildren(scrim);
  return sheet;
}
function ask(title, label, value = "") {
  return new Promise((resolve) => {
    const input = h("input", { type: "text", value });
    const box = h("div", {}, [
      h("label", { class: "field" }, [h("span", {}, [label]), input]),
      h("div", { class: "row" }, [
        h("button", { class: "btn ghost", onclick: () => { closeModal(); resolve(null); } }, ["Cancel"]),
        h("button", { class: "btn", onclick: () => { const v = input.value.trim(); closeModal(); resolve(v || null); } }, ["Save"]),
      ]),
    ]);
    modal(title, box);
    input.focus();
    input.select();
  });
}
function confirmBox(title, text, ok = "Delete") {
  return new Promise((resolve) => {
    modal(title, h("div", {}, [
      h("p", {}, [text]),
      h("div", { class: "row" }, [
        h("button", { class: "btn ghost", onclick: () => { closeModal(); resolve(false); } }, ["Cancel"]),
        h("button", { class: "btn danger", onclick: () => { closeModal(); resolve(true); } }, [ok]),
      ]),
    ]));
  });
}

function paintVersion() {
  if (!state.version) return;
  const host = document.getElementById("window") || document.body;
  let tag = document.getElementById("cove-version");
  if (!tag) {
    tag = document.createElement("div");
    tag.id = "cove-version";
    tag.className = "version-tag";
  }
  tag.textContent = state.version;
  host.append(tag);
}
async function boot() {
  try {
    const session = await api("GET", "/api/session");
    state.site = session.site_name || "FeedCove";
    state.preview = !!session.preview;
    state.demo = session.demo || null;
    state.reg = !!session.registration_enabled;
    state.version = session.version || "";
    paintVersion();
    if (!session.installed) return renderSetup();
    if (!session.user) return renderAuth();
    state.user = session.user;
    state.csrf = session.csrf;
    applyTheme(session.user.theme || "harbor", session.user.theme_colors);
    const data = await api("GET", "/api/bootstrap");
    adopt(data);
    renderApp();
    if (state.trashOpen) loadTrashItems();
    await loadArticles(false, true);
    scheduleDue(2000);
  } catch (err) {
    document.getElementById("app").replaceChildren(h("div", { class: "boot" }, [
      h("h1", {}, ["FeedCove could not open"]),
      h("p", {}, [err.message]),
      h("button", { class: "btn", onclick: () => location.reload() }, ["Try again"]),
    ]));
  }
}

function renderSetup() {
  const driver = { value: "sqlite" };
  const form = h("form", { class: "auth-card", onsubmit: submitSetup }, []);
  const serverBits = h("div", {});
  function paint() {
    const sqlite = driver.value === "sqlite";
    serverBits.replaceChildren(...(sqlite ? [
      field("Where to store the database file", h("input", { name: "path", type: "text", placeholder: "Leave blank for the usual data folder" })),
      h("p", { class: "hint" }, ["SQLite keeps everything in one file. You do not need to install a separate database program. It is a good fit for one person or a small group on a single server."]),
    ] : [
      field("Server address", h("input", { name: "host", value: "127.0.0.1" })),
      field("Port", h("input", { name: "port", type: "number", value: driver.value === "pgsql" ? "5432" : driver.value === "sqlsrv" ? "1433" : "3306" })),
      field("Database name", h("input", { name: "database", required: true })),
      field("Database username", h("input", { name: "db_user" })),
      field("Database password", h("input", { name: "db_password", type: "password" })),
    ]));
  }
  const cards = h("div", { class: "drivers" }, [
    ["sqlite", "SQLite", "One file. Easiest."],
    ["mysql", "MySQL / MariaDB", "A full database server."],
    ["pgsql", "PostgreSQL", "A full database server."],
    ["sqlsrv", "SQL Server", "Microsoft SQL Server."],
  ].map(([id, name, blurb]) => h("button", { type: "button", class: id === "sqlite" ? "on" : "", onclick: () => {
    driver.value = id;
    cards.querySelectorAll("button").forEach((b) => b.classList.toggle("on", b.dataset.id === id));
    paint();
  }, "data-id": id }, [h("strong", {}, [name]), h("div", { class: "tiny" }, [blurb])])));
  form.append(
    h("h2", {}, ["Set up FeedCove"]),
    h("p", { class: "hint" }, ["This takes a minute. The first account becomes the administrator. Do this before you share the address with anyone."]),
    h("p", { class: "side-label" }, ["Database"]),
    cards,
    serverBits,
    h("p", { class: "side-label" }, ["Your administrator account"]),
    field("Site name", h("input", { name: "site_name", value: "FeedCove" })),
    field("Your name", h("input", { name: "admin_name", required: true })),
    field("Username", h("input", { name: "admin_user", required: true, autocomplete: "username" })),
    field("Email", h("input", { name: "admin_email", type: "email", required: true })),
    field("Password", h("input", { name: "admin_password", type: "password", required: true, minlength: "8", autocomplete: "new-password" })),
    h("label", { class: "check" }, [h("input", { type: "checkbox", name: "sample", checked: true }), h("span", {}, ["Add a few sample subscriptions so the reader is not empty."])]),
    h("button", { class: "btn", type: "submit" }, ["Create my reader"]),
  );
  paint();
  document.getElementById("app").replaceChildren(h("div", { class: "setup-wrap" }, [
    h("section", { class: "auth-copy" }, [
      h("div", { class: "logo-mark" }),
      h("h1", {}, ["FeedCove"]),
      h("p", {}, ["A quiet place to read the sites you follow. It runs on your own server, and each person gets their own subscriptions."]),
    ]),
    h("section", { class: "auth-panel" }, [form]),
  ]));
  async function submitSetup(e) {
    e.preventDefault();
    const fd = new FormData(form);
    const body = Object.fromEntries(fd.entries());
    body.driver = driver.value;
    body.sample = form.querySelector('[name="sample"]').checked;
    try {
      const data = await api("POST", "/api/setup", body);
      state.user = data.user;
      state.csrf = data.csrf;
      location.reload();
    } catch (err) { toast(err.message, true); }
  }
}

function renderAuth() {
  const form = h("form", { class: "auth-card", onsubmit: async (e) => {
    e.preventDefault();
    const fd = new FormData(form);
    try {
      await api("POST", "/api/login", { username: fd.get("username"), password: fd.get("password") });
      location.reload();
    } catch (err) { toast(err.message, true); }
  } }, [
    h("h2", {}, ["Sign in"]),
    field("Username or email", h("input", { name: "username", required: true, autocomplete: "username", value: state.demo ? state.demo.username : "" })),
    field("Password", h("input", { name: "password", type: "password", required: true, autocomplete: "current-password", value: state.demo ? state.demo.password : "" })),
    h("button", { class: "btn", type: "submit" }, ["Sign in"]),
  ]);
  const extras = [];
  if (state.demo) extras.push(h("p", { class: "hint" }, ["This preview is already filled in. Username ", h("strong", {}, [state.demo.username]), ", password ", h("strong", {}, [state.demo.password]), "."]));
  if (state.reg) extras.push(h("button", { type: "button", class: "btn ghost", onclick: renderRegister }, ["Create an account"]));
  form.append(...extras);
  document.getElementById("app").replaceChildren(h("div", { class: "auth-wrap" }, [
    h("section", { class: "auth-copy" }, [
      h("div", { class: "logo-mark" }),
      h("h1", {}, [state.site || "FeedCove"]),
      h("p", {}, ["Read the web in one place. Folders, stars, and a story view that stays out of the way."]),
    ]),
    h("section", { class: "auth-panel" }, [form]),
  ]));
}
function renderRegister() {
  const form = h("form", { class: "auth-card", onsubmit: async (e) => {
    e.preventDefault();
    const fd = new FormData(form);
    try {
      await api("POST", "/api/register", Object.fromEntries(fd.entries()));
      location.reload();
    } catch (err) { toast(err.message, true); }
  } }, [
    h("h2", {}, ["Create an account"]),
    field("Name", h("input", { name: "display_name" })),
    field("Username", h("input", { name: "username", required: true })),
    field("Email", h("input", { name: "email", type: "email", required: true })),
    field("Password", h("input", { name: "password", type: "password", required: true, minlength: "8" })),
    h("p", { class: "hint" }, ["At least 8 characters."]),
    h("div", { class: "row" }, [
      h("button", { class: "btn", type: "submit" }, ["Create account"]),
      h("button", { class: "btn ghost", type: "button", onclick: renderAuth }, ["Back"]),
    ]),
  ]);
  document.querySelector(".auth-panel")?.replaceChildren(form);
}

function field(label, input) {
  return h("label", { class: "field" }, [h("span", {}, [label]), input]);
}

function renderApp() {
  const search = h("input", {
    id: "q", type: "search", placeholder: "Search articles", value: state.view.q || "",
    oninput: (e) => {
      state.view.q = e.target.value;
      clearTimeout(renderApp._t);
      renderApp._t = setTimeout(() => loadArticles(false, false), 220);
    },
  });
  const app = h("div", { class: "app-backdrop" }, [
    h("div", { class: "window", id: "window", "data-pane": state.pane }, [
      h("header", { class: "mobilebar" }, [
        h("button", { class: "icon-btn", onclick: () => setPane("nav"), "aria-label": "Library" }, [icon("menu")]),
        h("strong", { id: "mobile-title" }, [viewTitle()]),
        h("span", { style: "flex:1" }),
        h("button", { class: "icon-btn", onclick: () => setPane("list"), "aria-label": "Stories" }, [icon("all")]),
      ]),
      h("aside", { class: "sidebar" }, [
        h("div", { class: "brand" }, [h("div", { class: "logo-mark" }), h("strong", {}, ["FeedCove"])]),
        h("div", { class: "search" }, [icon("search"), search, h("button", { class: "clear", onclick: () => { search.value = ""; state.view.q = ""; loadArticles(false, false); }, "aria-label": "Clear search" }, [icon("x")])]),
        h("div", { class: "side-scroll", id: "side" }),
        h("footer", { class: "sidefoot", id: "sidefoot" }),
      ]),
      h("section", { class: "listpane", id: "listpane" }, [
        h("header", { class: "listhead", id: "listhead" }),
        h("div", { class: "stories", id: "stories" }),
      ]),
      h("article", { class: "reader", id: "reader" }),
    ]),
  ]);
  document.getElementById("app").replaceChildren(app);
  document.getElementById("stories")?.addEventListener("scroll", syncInlineTop);
  renderChrome();
  paintVersion();
}

function setPane(name) {
  state.pane = name;
  const w = document.getElementById("window");
  if (w) w.dataset.pane = name;
  const t = document.getElementById("mobile-title");
  if (t) t.textContent = viewTitle();
}

function renderChrome() {
  const side = document.getElementById("side");
  if (!side) return;
  const lib = (kind, label, ic, count) => h("button", {
    class: "nav-item" + (state.view.kind === kind && !state.view.q ? " active" : ""),
    onclick: () => openView({ kind, q: state.view.q }),
  }, [icon(ic), h("span", {}, [label]), count != null ? h("span", { class: "count" }, [String(count)]) : null]);
  const c = state.counts || {};
  const bits = [
    lib("unread", "Unread", "dot", c.unread || 0),
    lib("all", "All articles", "all", null),
    lib("starred", "Starred", "star", c.starred || 0),
    lib("later", "Read later", "later", c.later || 0),
  ];
  const tree = h("div", { id: "tree" });
  const folders = state.folders.filter((f) => !f.parent_id).sort((a, b) => a.position - b.position);
  for (const folder of folders) tree.append(folderBlock(folder));
  const loose = state.feeds.filter((f) => !f.folder_id).sort((a, b) => a.position - b.position);
  if (loose.length) {
    const box = h("div", { class: "kids", "data-folder": "" });
    loose.forEach((f) => box.append(feedRow(f)));
    tree.append(h("div", { class: "side-label" }, ["Loose feeds"]), box);
  }
  bits.push(
    h("div", { class: "side-label" }, [
      "Feeds",
      h("span", {}, [
        h("button", { class: "icon-btn", title: "New folder", onclick: newFolder, "aria-label": "New folder" }, [icon("folder")]),
        h("button", { class: "icon-btn", title: "Add a feed", onclick: () => addFeed(), "aria-label": "Add a feed" }, [icon("plus")]),
      ]),
    ]),
    tree,
    h("div", { class: "side-label" }, ["Tags", h("button", { class: "icon-btn", onclick: () => openSettings("tags"), "aria-label": "Edit tags" }, [icon("plus")])]),
    h("div", {}, state.tags.map((t) => h("button", {
      class: "tag-row" + (state.view.kind === "tag" && state.view.tag_id === t.id ? " active" : ""),
      onclick: () => openView({ kind: "tag", tag_id: t.id }),
    }, [
      h("i", { class: "dot", style: "background:" + t.color }),
      h("span", { class: "tag-name" }, [t.name]),
      h("span", { class: "count" }, [String(state.tagCounts[t.id] || 0)]),
    ]))),
    h("div", { class: "side-label" }, ["Saved views"]),
    h("div", {}, state.searches.length ? state.searches.map((s) => h("button", {
      class: "smart-row",
      onclick: () => openView({ kind: s.kind || "all", q: s.query || "", feed_id: s.feed_id, folder_id: s.folder_id, tag_id: s.tag_id }),
    }, [icon("search"), h("span", { class: "feed-name" }, [s.name])])) : h("p", { class: "tiny", style: "padding:0 8px" }, ["Save a search from the story list."])),
    trashBlock(),
  );
  side.replaceChildren(...bits);
  const foot = document.getElementById("sidefoot");
  foot.replaceChildren(
    h("span", { class: "who" }, [state.user.display_name || state.user.username]),
    h("button", { class: "icon-btn", title: "Notices", onclick: showNotes, "aria-label": "Notices" }, [icon("bell"), state.notes ? h("span", { class: "count" }, [String(state.notes)]) : null]),
    h("button", { class: "icon-btn", title: "Update feeds", onclick: refreshDue, "aria-label": "Update feeds" }, [icon("refresh")]),
    h("button", { class: "icon-btn", title: "Settings", onclick: () => openSettings("look"), "aria-label": "Settings" }, [icon("settings")]),
    h("button", { class: "icon-btn", title: "Sign out", onclick: signOut, "aria-label": "Sign out" }, [icon("logout")]),
  );
  renderListHead();
  const lp = document.getElementById("listpane");
  if (lp) lp.className = "listpane mode-" + state.mode;
  const reader = document.getElementById("reader");
  if (reader && state.mode !== "inline") reader.className = readerFace();
  const win = document.getElementById("window");
  if (win) win.classList.toggle("layout-inline", state.mode === "inline");
  applyPanels();
}

function trashTotal() {
  return (state.counts.trash || 0) + (state.removed?.length || 0);
}
function trashBlock() {
  const open = !!state.trashOpen;
  const total = trashTotal();
  const body = [];
  if (open) {
    if (!total) {
      body.push(h("p", { class: "tiny trash-empty" }, ["Nothing in the trash."]));
    } else {
      body.push(h("div", { class: "trash-tools" }, [
        (state.counts.trash || 0) ? h("button", { type: "button", class: "text-btn", onclick: () => openView({ kind: "trash" }) }, ["Show stories"]) : null,
        h("button", { type: "button", class: "text-btn danger", onclick: emptyTrash }, ["Empty trash"]),
      ]));
    }
    if (state.removed?.length) {
      body.push(h("p", { class: "tiny trash-kind" }, ["Subscriptions"]));
      for (const f of state.removed) {
        body.push(h("div", { class: "trash-item" }, [
          h("span", { class: "feed-name", title: f.title }, [f.title]),
          h("button", { type: "button", class: "text-btn", onclick: () => restoreFeed(f.id) }, ["Restore"]),
          h("button", { type: "button", class: "text-btn danger", onclick: () => purgeFeed(f) }, ["Delete"]),
        ]));
      }
    }
    const stories = state.counts.trash || 0;
    if (stories) {
      body.push(h("p", { class: "tiny trash-kind" }, ["Stories"]));
      if (!state.trashLoaded) {
        body.push(h("p", { class: "tiny trash-empty" }, ["Loading…"]));
      } else if (!state.trashStories.length) {
        body.push(h("p", { class: "tiny trash-empty" }, ["Could not list those stories. Open the story list."]));
      } else {
        for (const a of state.trashStories) {
          body.push(h("div", { class: "trash-item" }, [
            h("button", { type: "button", class: "feed-name", title: a.title, onclick: () => openTrashed(a) }, [a.title]),
            h("button", { type: "button", class: "text-btn", onclick: () => restoreStory(a) }, ["Restore"]),
            h("button", { type: "button", class: "text-btn danger", onclick: () => purgeStory(a) }, ["Delete"]),
          ]));
        }
        if (state.trashStoryTotal > state.trashStories.length) {
          body.push(h("button", { type: "button", class: "text-btn", onclick: () => openView({ kind: "trash" }) }, ["Show all " + state.trashStoryTotal + " stories"]));
        }
      }
    }
  }
  return h("div", { class: "trash-block" }, [
    h("button", {
      type: "button",
      class: "trash-toggle" + (state.view.kind === "trash" && !state.view.q ? " active" : ""),
      onclick: toggleTrash,
      "aria-expanded": open ? "true" : "false",
    }, [
      h("span", { class: "chev" + (open ? " open" : ""), "aria-hidden": "true" }, [icon("chev")]),
      icon("trash"),
      h("span", { class: "feed-name" }, ["Trash"]),
      h("span", { class: "count" }, [String(total)]),
    ]),
    open ? h("div", { class: "trash-body" }, body) : null,
  ]);
}
function toggleTrash() {
  state.trashOpen = !state.trashOpen;
  try { localStorage.setItem("cove-trash-open", state.trashOpen ? "1" : "0"); } catch { /* ignore */ }
  renderChrome();
  if (state.trashOpen) loadTrashItems();
}
async function loadTrashItems() {
  if (!state.trashOpen) return;
  const token = ++trashToken;
  try {
    const data = await api("GET", "/api/articles?kind=trash&limit=30&offset=0");
    if (token !== trashToken) return;
    state.trashStories = data.articles || [];
    state.trashStoryTotal = data.total || 0;
    state.trashLoaded = true;
    renderChrome();
  } catch (err) {
    state.trashLoaded = true;
    toast(err.message, true);
  }
}
async function openTrashed(a) {
  if (state.view.kind !== "trash") await openView({ kind: "trash" });
  await openArticle(a.id, false);
}
function feedsInside(id) {
  let n = state.feeds.filter((f) => f.folder_id === id).length;
  for (const child of state.folders) if (child.parent_id === id) n += feedsInside(child.id);
  return n;
}
function folderMenu(folder) {
  const form = h("form", { onsubmit: rename }, [
    field("Name", h("input", { name: "name", value: folder.name, required: true })),
    h("div", { class: "row" }, [
      h("button", { class: "btn", type: "submit" }, ["Save"]),
      h("button", { class: "btn danger", type: "button", onclick: () => removeFolder(folder) }, ["Delete folder"]),
    ]),
  ]);
  modal(folder.name, form);
  async function rename(e) {
    e.preventDefault();
    try {
      await api("PATCH", "/api/folders/" + folder.id, { name: new FormData(form).get("name") });
      closeModal();
      await reload();
    } catch (err) { toast(err.message, true); }
  }
}
async function removeFolder(folder) {
  const feeds = feedsInside(folder.id);
  const kids = state.folders.filter((f) => f.parent_id === folder.id).length;
  const parent = folder.parent_id
    ? (state.folders.find((f) => f.id === folder.parent_id)?.name || "the folder above")
    : "the top of the library";
  let text = "Delete the empty folder “" + folder.name + "”?";
  if (feeds || kids) {
    const bits = [];
    if (feeds) bits.push(feeds + (feeds === 1 ? " feed" : " feeds"));
    if (kids) bits.push(kids + (kids === 1 ? " folder inside it" : " folders inside it"));
    text = "“" + folder.name + "” contains " + bits.join(" and ") + ". The folder will be removed. Feeds and folders inside it are not deleted. They move up into " + parent + ".";
  }
  if (!await confirmBox("Delete folder", text, "Delete folder")) return;
  try {
    await api("DELETE", "/api/folders/" + folder.id);
    closeModal();
    await reload();
    if (state.view.kind === "folder" && state.view.folder_id === folder.id) openView({ kind: "unread" });
    toast("Folder deleted.");
  } catch (err) { toast(err.message, true); }
}
function folderBlock(folder) {
  const open = !state.collapsed[folder.id];
  const kids = h("div", { class: "kids", hidden: open ? null : "" });
  if (open) {
    state.folders.filter((f) => f.parent_id === folder.id).sort((a, b) => a.position - b.position).forEach((f) => kids.append(folderBlock(f)));
    state.feeds.filter((f) => f.folder_id === folder.id).sort((a, b) => a.position - b.position).forEach((f) => kids.append(feedRow(f)));
  }
  const row = h("div", {
    class: "frow" + (state.view.kind === "folder" && state.view.folder_id === folder.id ? " active" : ""),
    "data-kind": "folder",
    "data-id": folder.id,
    onclick: (e) => {
      if (e.target.closest(".grip, .chev, .icon-btn")) return;
      openView({ kind: "folder", folder_id: folder.id });
    },
  }, [
    h("button", { class: "chev" + (open ? " open" : ""), onclick: (e) => { e.stopPropagation(); state.collapsed[folder.id] = !state.collapsed[folder.id]; renderChrome(); }, "aria-label": open ? "Collapse folder" : "Expand folder" }, [icon("chev")]),
    icon("folder"),
    h("span", { class: "folder-name" }, [folder.name]),
    h("span", { class: "count" }, [folderUnread(folder.id) ? String(folderUnread(folder.id)) : ""]),
    h("button", { class: "icon-btn", "aria-label": "Folder options", title: "Folder options", onclick: (e) => { e.stopPropagation(); folderMenu(folder); } }, [icon("more")]),
    grip("folder", folder.id),
  ]);
  return h("div", { class: "branch" }, [row, kids]);
}
function feedRow(feed) {
  return h("div", {
    class: "feed" + (unreadOf(feed.id) ? " has-unread" : "") + (state.view.kind === "feed" && state.view.feed_id === feed.id ? " active" : ""),
    "data-kind": "feed", "data-id": feed.id, "data-folder": feed.folder_id || "",
    onclick: (e) => {
      if (e.target.closest(".grip, .icon-btn")) return;
      openView({ kind: "feed", feed_id: feed.id });
    },
  }, [
    grip("feed", feed.id),
    feedIcon(feed),
    h("span", { class: "feed-name" }, [feed.title]),
    feed.last_error ? h("span", { class: "warn", title: feed.last_error }, ["!"]) : null,
    (feed.kind === "scrape" ? h("span", { class: "tiny" }, ["web"]) : null),
    h("span", { class: "count" }, [unreadOf(feed.id) ? String(unreadOf(feed.id)) : ""]),
    h("button", { class: "icon-btn", title: "Check this feed", "aria-label": "Check this feed for new stories", onclick: (e) => { e.stopPropagation(); refreshOne(feed); } }, [icon("refresh")]),
    h("button", { class: "icon-btn", title: "Mark all read", "aria-label": "Mark all stories in this feed as read", onclick: (e) => { e.stopPropagation(); markFeedRead(feed); } }, [icon("check")]),
    h("button", { class: "icon-btn", "aria-label": "Feed options", onclick: (e) => { e.stopPropagation(); feedMenu(feed); } }, [icon("more")]),
  ]);
}
function feedIcon(feed) {
  const fallback = () => h("span", { class: "avatar", style: "background:" + hue(feed.title) }, [letter(feed.title)]);
  if (!feed.icon_url) return fallback();
  const img = h("img", { class: "favicon", src: feed.icon_url, alt: "" });
  img.addEventListener("error", () => img.replaceWith(fallback()));
  return img;
}
async function refreshOne(feed) {
  try {
    toast("Checking “" + feed.title + "”…");
    const data = await api("POST", "/api/feeds/" + feed.id + "/refresh");
    applyCountsLocal(data);
    if (data.feeds) state.feeds = data.feeds;
    renderChrome();
    if (state.view.kind === "feed" && Number(state.view.feed_id) === Number(feed.id)) await loadArticles(false, false);
    toast(data.error ? data.error : ("Added " + (data.added || 0) + (data.added === 1 ? " story." : " stories.")), !!data.error);
  } catch (err) { toast(err.message, true); }
}
async function markFeedRead(feed) {
  try {
    const data = await api("POST", "/api/articles/mark-read", { kind: "feed", feed_id: feed.id });
    applyCountsLocal(data);
    if (state.view.kind === "feed" && Number(state.view.feed_id) === Number(feed.id)) {
      state.articles.forEach((a) => { a.is_read = 1; });
      if (state.current && Number(state.current.feed_id) === Number(feed.id)) state.current.is_read = 1;
      renderList();
      renderReader();
    }
    renderChrome();
    toast("Marked “" + feed.title + "” as read.");
  } catch (err) { toast(err.message, true); }
}
function grip(kind, id) {
  const g = h("button", { class: "grip", "aria-label": "Drag to reorder", title: "Drag to reorder" }, [icon("grip")]);
  g.addEventListener("pointerdown", (e) => startDrag(e, g, kind, id));
  return g;
}

let drag = null;
function clearDropMarks() {
  document.querySelectorAll(".drop-into, .drop-before, .drop-after").forEach((n) => {
    n.classList.remove("drop-into", "drop-before", "drop-after");
  });
}
function startDrag(e, handle, kind, id) {
  if (e.button != null && e.button !== 0) return;
  e.preventDefault();
  e.stopPropagation();
  const source = handle.closest("[data-kind]");
  const label = kind === "feed"
    ? (state.feeds.find((f) => f.id === id)?.title || "Feed")
    : (state.folders.find((f) => f.id === id)?.name || "Folder");
  drag = { kind, id, into: null, before: null, beforeId: null, moved: false, x: e.clientX, y: e.clientY };
  source?.classList.add("is-dragging");
  const ghost = h("div", { class: "drag-ghost" }, ["Moving " + label]);
  ghost.style.left = (e.clientX + 14) + "px";
  ghost.style.top = (e.clientY + 16) + "px";
  document.body.append(ghost);
  document.body.classList.add("is-sorting");
  handle.setPointerCapture?.(e.pointerId);
  const move = (ev) => {
    if (Math.abs(ev.clientX - drag.x) + Math.abs(ev.clientY - drag.y) > 4) drag.moved = true;
    ghost.style.left = (ev.clientX + 14) + "px";
    ghost.style.top = (ev.clientY + 16) + "px";
    clearDropMarks();
    const el = document.elementFromPoint(ev.clientX, ev.clientY);
    const row = el?.closest?.("[data-kind]");
    drag.into = drag.beforeId = null;
    if (!row || Number(row.dataset.id) === id) {
      ghost.textContent = "Moving " + label;
      return;
    }
    if (kind === "feed" && row.dataset.kind === "folder") {
      row.classList.add("drop-into");
      drag.into = Number(row.dataset.id);
      const name = state.folders.find((f) => f.id === drag.into)?.name || "folder";
      ghost.textContent = "Drop into " + name;
      return;
    }
    if (row.dataset.kind === kind) {
      const box = row.getBoundingClientRect();
      drag.before = ev.clientY < box.top + box.height / 2;
      drag.beforeId = Number(row.dataset.id);
      row.classList.add(drag.before ? "drop-before" : "drop-after");
      ghost.textContent = (drag.before ? "Place above " : "Place below ") + (row.querySelector(".feed-name, .folder-name")?.textContent || "this");
    }
  };
  const up = () => {
    document.removeEventListener("pointermove", move);
    document.removeEventListener("pointerup", up);
    clearDropMarks();
    source?.classList.remove("is-dragging");
    ghost.remove();
    document.body.classList.remove("is-sorting");
    const info = drag;
    drag = null;
    if (info?.moved) {
      const stop = (ev) => {
        ev.preventDefault();
        ev.stopPropagation();
        document.removeEventListener("click", stop, true);
      };
      document.addEventListener("click", stop, true);
    }
    if (info && (info.into || info.beforeId)) finishDrag(info);
  };
  document.addEventListener("pointermove", move);
  document.addEventListener("pointerup", up);
}
async function finishDrag(info) {
  if (info.kind === "feed") {
    const moving = state.feeds.find((f) => f.id === info.id);
    if (!moving) return;
    let folder = moving.folder_id;
    if (info.into) folder = info.into;
    if (info.beforeId) {
      const other = state.feeds.find((f) => f.id === info.beforeId);
      if (other) folder = other.folder_id;
    }
    const siblings = state.feeds.filter((f) => f.id !== moving.id && (f.folder_id || null) === (folder || null)).sort((a, b) => a.position - b.position);
    let idx = siblings.length;
    if (info.beforeId && !info.into) {
      idx = siblings.findIndex((f) => f.id === info.beforeId);
      if (idx < 0) idx = siblings.length;
      if (!info.before) idx += 1;
    }
    moving.folder_id = folder || null;
    siblings.splice(idx, 0, moving);
    siblings.forEach((f, i) => { f.position = i; });
    const payload = state.feeds.map((f) => ({ id: f.id, folder_id: f.folder_id, position: f.position }));
    renderChrome();
    try { await api("POST", "/api/organize", { feeds: payload }); } catch (err) { toast(err.message, true); }
    return;
  }
  const moving = state.folders.find((f) => f.id === info.id);
  if (!moving || !info.beforeId) return;
  const other = state.folders.find((f) => f.id === info.beforeId);
  if (!other || other.parent_id !== moving.parent_id) return;
  const siblings = state.folders.filter((f) => f.id !== moving.id && f.parent_id === moving.parent_id).sort((a, b) => a.position - b.position);
  let idx = siblings.findIndex((f) => f.id === info.beforeId);
  if (!info.before) idx += 1;
  siblings.splice(Math.max(0, idx), 0, moving);
  siblings.forEach((f, i) => { f.position = i; });
  renderChrome();
  try {
    await api("POST", "/api/organize", { folders: state.folders.map((f) => ({ id: f.id, parent_id: f.parent_id, position: f.position })) });
  } catch (err) { toast(err.message, true); }
}

function readerFace() {
  if (state.mode === "compact") return "reader read-compact";
  if (state.mode === "card") return "reader read-card";
  if (state.mode === "magazine") return "reader read-magazine";
  return "reader";
}
function renderListHead() {
  const head = document.getElementById("listhead");
  if (!head) return;
  const current = MODES.find((m) => m[0] === state.mode) || MODES[0];
  head.replaceChildren(
    h("div", { class: "listhead-top" }, [
      h("h1", {}, [viewTitle(), h("span", {}, [String(viewCount())])]),
      h("div", { class: "seg", role: "group", "aria-label": "View" }, MODES.map(([id, label, note]) => h("button", {
        class: state.mode === id ? "on" : "",
        title: label + ". " + note,
        "aria-label": label + " view",
        onclick: () => setMode(id),
      }, [icon(id)]))),
    ]),
    h("p", { class: "mode-note" }, [current[2]]),
    h("div", { class: "list-tools" }, [
      h("button", { class: "text-btn", onclick: () => setSort(state.sort === "newest" ? "oldest" : "newest") }, [state.sort === "newest" ? "Newest" : "Oldest"]),
      h("button", { class: "text-btn", onclick: markVisibleRead }, [state.view.kind === "feed" ? "Mark all read" : "Mark read"]),
      state.view.kind === "trash" ? h("button", { class: "text-btn danger", onclick: emptyTrash }, ["Empty trash"]) : h("button", { class: "text-btn", onclick: saveSearch }, ["Save view"]),
    ]),
  );
}

function renderList() {
  const box = document.getElementById("stories");
  if (!box) return;
  if (state.mode === "inline" && state.view.kind === "unread" && state.current && !state.articles.some((a) => Number(a.id) === Number(state.current.id))) {
    state.articles.unshift(state.current);
  }
  if (state.view.kind === "unread") {
    state.articles = state.articles.filter((a) => !a.is_read || (state.mode === "inline" && state.current && Number(a.id) === Number(state.current.id)));
  }
  renderListHead();
  if (!state.articles.length) {
    const trash = state.view.kind === "trash";
    box.replaceChildren(h("div", { class: "empty" }, [
      h("h2", {}, [trash ? "No deleted stories" : "Nothing here"]),
      h("p", {}, [trash ? "Removed subscriptions are listed under Trash in the library. Stories you delete show up here." : "Try another folder, or add a feed with the plus button."]),
      trash && trashTotal() ? h("button", { class: "btn danger", onclick: emptyTrash }, ["Empty trash"]) : null,
    ]));
    syncInlineTop();
    return;
  }
  const nodes = [];
  let prev = "";
  for (const a of state.articles) {
    const group = storyGroup(a.published_at);
    if (group.key !== prev) {
      nodes.push(h("div", { class: "day-sep", role: "separator" }, [group.label]));
      prev = group.key;
    }
    nodes.push(storyEl(a));
  }
  if (state.articles.length < state.total) {
    nodes.push(h("div", { class: "more-row" }, [h("button", { class: "btn ghost", onclick: () => loadArticles(true, false) }, ["Show more"])]));
  }
  box.replaceChildren(...nodes);
  syncInlineTop();
}
function syncInlineTop() {
  const pane = document.getElementById("listpane");
  if (!pane) return;
  const scroller = document.getElementById("stories");
  const row = document.querySelector(".story-block.is-open .story");
  let btn = document.getElementById("inline-jump");
  if (state.mode !== "inline" || !row || !scroller) {
    btn?.remove();
    return;
  }
  if (!btn) {
    btn = h("button", { id: "inline-jump", class: "inline-jump", type: "button" }, [icon("chev"), "Top of story"]);
    btn.addEventListener("click", () => {
      const head = document.querySelector(".story-block.is-open .story");
      const box = document.getElementById("stories");
      if (!head || !box) return;
      const delta = head.getBoundingClientRect().top - box.getBoundingClientRect().top;
      box.scrollTo({ top: Math.max(0, box.scrollTop + delta - 8), behavior: "smooth" });
    });
    pane.append(btn);
  }
  const above = row.getBoundingClientRect().top < scroller.getBoundingClientRect().top - 8;
  btn.hidden = !above;
}
function storyButton(a) {
  const bits = [];
  if (a.is_starred) bits.push(h("span", { class: "pill" }, ["Starred"]));
  if (a.is_later) bits.push(h("span", { class: "pill" }, ["Later"]));
  if (a.has_audio) bits.push(icon("headphones"));
  if (a.has_video) bits.push(icon("play"));
  if (a.is_duplicate) bits.push(h("span", { class: "pill" }, ["Duplicate"]));
  (a.tags || []).forEach((t) => bits.push(h("span", { class: "pill", style: "background:" + t.color + "22;color:" + t.color }, [t.name])));
  return h("button", {
    type: "button",
    class: "story" + (a.is_read ? "" : " is-unread") + (state.selected === a.id ? " is-selected" : ""),
    "data-id": a.id,
    onclick: () => {
      if (state.mode === "inline" && state.current && Number(state.current.id) === Number(a.id)) {
        state.current = null;
        state.selected = null;
        renderReader();
        return;
      }
      openArticle(a.id, true);
    },
  }, [
    h("div", { class: "story-main" }, [
      h("div", { class: "kicker" }, [
        a.is_read ? null : h("i", { class: "dot" }),
        h("span", { class: "avatar", style: "background:" + hue(a.feed_title) }, [letter(a.feed_title)]),
        h("span", {}, [a.feed_title || "Feed"]),
        h("span", {}, ["·"]),
        h("span", {}, [ago(a.published_at)]),
      ]),
      h("h3", { class: "story-title" }, [a.title]),
      a.summary ? h("p", { class: "story-excerpt" }, [a.summary]) : null,
      bits.length ? h("div", { class: "flags" }, bits) : null,
    ]),
    a.image ? h("img", { class: "thumb", src: a.image, alt: "" }) : null,
  ]);
}

function storyActions(a) {
  if (state.view.kind !== "trash") return null;
  return h("div", { class: "trash-actions" }, [
    h("button", { type: "button", class: "text-btn", onclick: () => restoreStory(a) }, ["Restore"]),
    h("button", { type: "button", class: "text-btn danger", onclick: () => purgeStory(a) }, ["Delete"]),
  ]);
}
function storyEl(a) {
  const button = storyButton(a);
  const acts = storyActions(a);
  if (state.mode !== "inline") {
    return acts ? h("div", { class: "story-wrap" }, [button, acts]) : button;
  }
  const open = !!(state.current && Number(state.current.id) === Number(a.id));
  const wrap = h("div", { class: "story-block" + (open ? " is-open" : "") }, [button]);
  if (acts) wrap.append(acts);
  if (open) wrap.append(h("div", { class: "inline-read" }, [articleInner(state.current)]));
  return wrap;
}

function videoOf(a) {
  let url = String(a.video_url || "");
  let type = String(a.video_type || "");
  if (!url) {
    const html = String(a.content || "");
    const tag = html.match(/<(?:video|source)\b[^>]*\bsrc="([^"]+)"/i);
    const link = html.match(/href="(https?:\/\/[^"]+\.(?:mp4|webm|m4v)(?:\?[^"]*)?)"/i);
    url = (tag && tag[1]) || (link && link[1]) || "";
    url = url.replaceAll("&amp;", "&");
  }
  if (!url) return { url: "", src: "", type: "" };
  if (!type) type = /\.webm(\?|#|$)/i.test(url) ? "video/webm" : "video/mp4";
  let host = "";
  try { host = new URL(url).hostname.toLowerCase(); } catch { host = ""; }
  const src = host === "video.twimg.com" && state.settings.proxy_x_videos !== false ? ("/api/media?u=" + encodeURIComponent(url)) : url;
  return { url, src, type };
}

function articleInner(a) {
  const found = videoOf(a);
  const yt = String(found.url || "").match(/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([\w-]{6,})/);
  const media = [];
  if (a.audio_url) media.push(h("audio", { controls: true, preload: "none", src: a.audio_url }));
  if (yt) {
    media.push(h("div", { class: "embed" }, [h("iframe", {
      src: "https://www.youtube-nocookie.com/embed/" + yt[1],
      title: a.title, allowfullscreen: true, loading: "lazy",
      allow: "accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture",
    })]));
  } else if (found.url) {
    media.push(h("video", { controls: true, playsinline: true, preload: "metadata" }, [
      h("source", { src: found.src, type: found.type || "video/mp4" }),
    ]));
  }
  const showHero = state.mode !== "compact" && a.image && !String(a.content || "").includes(a.image);
  const body = h("div", { class: "reader-body" });
  body.innerHTML = a.content || "<p></p>";
  return h("div", { class: "reader-inner" }, [
    h("button", { class: "back-btn icon-btn", onclick: () => setPane("list"), "aria-label": "Back to stories" }, [icon("back"), "Stories"]),
    state.mode === "compact" ? null : h("div", { class: "reader-kicker" }, [a.feed_title || ""]),
    h("h1", {}, [a.title]),
    h("div", { class: "meta" }, [
      a.author || "Unknown author",
      "·",
      ago(a.published_at),
      "·",
      (a.minutes || 1) + " min read",
    ]),
    h("div", { class: "actions" }, [
      actionBtn("star", "Star", !!a.is_starred, () => mutate([a.id], { star: !a.is_starred })),
      actionBtn("later", "Read later", !!a.is_later, () => mutate([a.id], { later: !a.is_later })),
      actionBtn(a.is_read ? "dot" : "check", a.is_read ? "Mark unread" : "Mark read", false, () => mutate([a.id], { read: !a.is_read })),
      actionBtn("trash", a.deleted_at ? "Restore" : "Trash", false, () => a.deleted_at ? restoreStory(a) : mutate([a.id], { trash: true })),
      a.deleted_at ? actionBtn("x", "Delete forever", false, () => purgeStory(a)) : null,
      h("button", { class: "icon-btn", title: "Tags", onclick: () => tagPicker(a) }, [icon("hash")]),
      a.url ? h("a", { class: "icon-btn", href: a.url, target: "_blank", rel: "noopener", title: "Open original" }, [icon("external")]) : null,
      a.url ? h("button", { class: "icon-btn", title: "Copy link", onclick: () => copyLink(a.url) }, [icon("link")]) : null,
    ]),
    (a.tags || []).length ? h("div", { class: "flags" }, a.tags.map((t) => h("span", { class: "pill", style: "background:" + t.color + "22;color:" + t.color }, [t.name]))) : null,
    ...media,
    showHero ? h("img", { class: "hero", src: a.image, alt: "" }) : null,
    body,
  ]);
}

function renderReader() {
  if (state.mode === "inline") {
    const box = document.getElementById("stories");
    const top = box ? box.scrollTop : 0;
    renderList();
    if (box) box.scrollTop = top;
    syncInlineTop();
    return;
  }
  const root = document.getElementById("reader");
  if (!root) return;
  root.className = readerFace();
  const a = state.current;
  if (!a) {
    root.replaceChildren(h("div", { class: "reader-empty" }, [
      h("h2", {}, ["Pick a story"]),
      h("p", {}, ["It will open here. On a phone, it takes the whole screen."]),
    ]));
    return;
  }
  root.replaceChildren(h("div", { class: "reader-scroll" }, [articleInner(a)]));
}
function actionBtn(ic, label, on, fn) {
  return h("button", { class: "icon-btn" + (on ? " on" : ""), title: label, "aria-label": label, onclick: fn }, [icon(ic)]);
}

async function openView(view) {
  state.view = { kind: "unread", q: "", ...view };
  state.current = null;
  const q = document.getElementById("q");
  if (q && q.value !== (state.view.q || "")) q.value = state.view.q || "";
  setPane("list");
  renderChrome();
  await loadArticles(false, true);
}
async function loadArticles(append, openFirst) {
  const token = ++loadToken;
  const v = state.view;
  const params = new URLSearchParams({
    kind: v.kind || "unread",
    q: v.q || "",
    sort: state.sort,
    limit: "30",
    offset: String(append ? state.articles.length : 0),
  });
  if (v.feed_id) params.set("feed_id", v.feed_id);
  if (v.folder_id) params.set("folder_id", v.folder_id);
  if (v.tag_id) params.set("tag_id", v.tag_id);
  try {
    const data = await api("GET", "/api/articles?" + params.toString());
    if (token !== loadToken) return;
    state.total = data.total;
    state.articles = append ? state.articles.concat(data.articles) : data.articles;
    renderList();
    if (!append && openFirst && state.articles[0] && window.innerWidth >= 960) {
      await openArticle(state.articles[0].id, false);
    } else if (!append && !state.articles.length) {
      state.current = null;
      renderReader();
    }
  } catch (err) {
    toast(err.message, true);
  }
}
async function openArticle(id, mark) {
  state.selected = id;
  document.querySelectorAll(".story").forEach((el) => el.classList.toggle("is-selected", Number(el.dataset.id) === id));
  try {
    const data = await api("GET", "/api/articles/" + id);
    state.current = data.article;
    renderReader();
    if (window.innerWidth < 960 && state.mode !== "inline") setPane("read");
    const fresh = state.articles.find((a) => a.id === id);
    if (mark && state.user.mark_read_on_open && fresh && !fresh.is_read && !data.article.deleted_at) {
      await mutate([id], { read: true });
    }
  } catch (err) { toast(err.message, true); }
}
async function mutate(ids, patch) {
  const data = await api("POST", "/api/articles/state", { ids, ...patch });
  applyCountsLocal(data);
  for (const a of state.articles) {
    if (!ids.includes(a.id)) continue;
    if ("read" in patch) a.is_read = patch.read ? 1 : 0;
    if ("star" in patch) a.is_starred = patch.star ? 1 : 0;
    if ("later" in patch) a.is_later = patch.later ? 1 : 0;
  }
  if (state.current && ids.includes(state.current.id)) {
    if ("read" in patch) state.current.is_read = patch.read ? 1 : 0;
    if ("star" in patch) state.current.is_starred = patch.star ? 1 : 0;
    if ("later" in patch) state.current.is_later = patch.later ? 1 : 0;
    if (patch.trash) state.current.deleted_at = new Date().toISOString();
    if (patch.restore) state.current.deleted_at = null;
  }
  if (patch.trash || patch.purge || (patch.restore && state.view.kind === "trash")) {
    state.articles = state.articles.filter((a) => !ids.includes(a.id));
  }
  if (patch.restore && state.view.kind === "trash" && state.current && ids.includes(state.current.id)) {
    state.current = null;
  }
  if (state.view.kind === "unread") {
    state.articles = state.articles.filter((a) => !a.is_read || (state.mode === "inline" && state.current && Number(a.id) === Number(state.current.id)));
  }
  if (state.view.kind === "starred") state.articles = state.articles.filter((a) => a.is_starred);
  if (state.view.kind === "later") state.articles = state.articles.filter((a) => a.is_later);
  renderChrome();
  renderList();
  renderReader();
  if (state.trashOpen && (patch.trash || patch.purge || patch.restore)) loadTrashItems();
}
function applyCountsLocal(data) {
  if (data.counts) state.counts = data.counts;
  if (data.feed_unread) state.feedUnread = data.feed_unread;
  if (data.tag_counts) state.tagCounts = data.tag_counts;
  if ("notifications" in data) state.notes = data.notifications;
}

async function setMode(mode) {
  state.mode = mode;
  state.user.list_mode = mode;
  if (mode === "inline") setPane("list");
  renderChrome();
  renderList();
  renderReader();
  api("PATCH", "/api/me", { list_mode: mode }).catch(() => {});
}
async function setSort(sort) {
  state.sort = sort;
  state.user.sort = sort;
  api("PATCH", "/api/me", { sort }).catch(() => {});
  await loadArticles(false, false);
}
async function markVisibleRead() {
  try {
    const data = await api("POST", "/api/articles/mark-read", { ...state.view, kind: state.view.kind });
    applyCountsLocal(data);
    state.articles.forEach((a) => { a.is_read = 1; });
    if (state.view.kind === "unread") state.articles = [];
    if (state.current) state.current.is_read = 1;
    renderChrome();
    renderList();
    renderReader();
    toast("Marked as read.");
  } catch (err) { toast(err.message, true); }
}
async function saveSearch() {
  const name = await ask("Save this view", "Name", state.view.q ? "Search: " + state.view.q : viewTitle());
  if (!name) return;
  try {
    await api("POST", "/api/searches", { name, q: state.view.q || "", kind: state.view.kind, feed_id: state.view.feed_id, folder_id: state.view.folder_id, tag_id: state.view.tag_id });
    await reload();
    toast("Saved.");
  } catch (err) { toast(err.message, true); }
}
async function reload() {
  const data = await api("GET", "/api/bootstrap");
  adopt(data);
  renderChrome();
  if (repaintSettings) repaintSettings();
  if (state.trashOpen) loadTrashItems();
}
async function refreshDue() {
  if (state.refreshing) return;
  clearTimeout(dueTimer);
  state.refreshing = true;
  let added = 0;
  let checked = 0;
  try {
    toast("Checking for new stories…");
    for (;;) {
      const data = await api("POST", "/api/feeds/refresh", { due_only: true });
      added += data.added || 0;
      checked += data.feeds || 0;
      applyCountsLocal(data);
      if (!data.remaining) break;
      if (checked > 500) break;
    }
    if (added) await loadArticles(false, false);
    renderChrome();
    toast(checked ? ("Checked " + checked + " feeds, " + added + " new stories.") : "Nothing is due for a check yet.");
  } catch (err) {
    toast(err.message, true);
  } finally {
    state.refreshing = false;
    scheduleDue(45000);
  }
}
let dueTimer = null;
function scheduleDue(ms) {
  clearTimeout(dueTimer);
  dueTimer = setTimeout(runDue, ms);
}
async function runDue() {
  if (!state.user || state.refreshing || document.hidden) {
    scheduleDue(20000);
    return;
  }
  state.refreshing = true;
  try {
    const data = await api("POST", "/api/feeds/refresh", { due_only: true });
    if ((data.added || 0) > 0) {
      applyCountsLocal(data);
      await loadArticles(false, false);
      toast(data.added + (data.added === 1 ? " new story." : " new stories."));
    }
    scheduleDue((data.remaining || 0) > 0 ? 1500 : 45000);
  } catch {
    scheduleDue(60000);
  } finally {
    state.refreshing = false;
  }
}
document.addEventListener("visibilitychange", () => {
  if (!document.hidden && state.user) scheduleDue(800);
});
async function signOut() {
  try {
    await api("POST", "/api/logout");
    location.reload();
  } catch (err) {
    toast(err.message, true);
  }
}
async function newFolder() {
  const name = await ask("New folder", "Folder name");
  if (!name) return;
  try {
    await api("POST", "/api/folders", { name });
    await reload();
  } catch (err) { toast(err.message, true); }
}
async function copyLink(url) {
  try { await navigator.clipboard.writeText(url); toast("Link copied."); }
  catch { toast(url); }
}
async function emptyTrash() {
  if (!await confirmBox("Empty trash", "This permanently deletes everything in the trash, including removed subscriptions.", "Empty trash")) return;
  try {
    const data = await api("POST", "/api/articles/state", { empty_trash: true });
    applyCountsLocal(data);
    state.trashStories = [];
    state.trashStoryTotal = 0;
    state.removed = [];
    const viewingTrash = state.view.kind === "trash";
    if (viewingTrash) {
      state.articles = [];
      state.current = null;
      state.total = 0;
    }
    await reload();
    if (viewingTrash) {
      renderReader();
      renderList();
    }
  } catch (err) { toast(err.message, true); }
}
async function restoreFeed(id) {
  try {
    await api("PATCH", "/api/feeds/" + id, { restore: true });
    await reload();
    toast("Subscription restored.");
  } catch (err) { toast(err.message, true); }
}
async function purgeFeed(feed) {
  if (!await confirmBox("Delete subscription", "“" + feed.title + "” and its stories are deleted permanently. This cannot be undone.", "Delete")) return;
  try {
    await api("DELETE", "/api/feeds/" + feed.id + "?purge=1");
    if (state.view.kind === "feed" && state.view.feed_id === feed.id) state.view = { kind: "unread", q: "" };
    await reload();
    toast("Subscription deleted.");
  } catch (err) { toast(err.message, true); }
}
async function restoreStory(a) {
  try {
    await mutate([a.id], { restore: true });
    toast("Story restored.");
  } catch (err) { toast(err.message, true); }
}
async function purgeStory(a) {
  if (!await confirmBox("Delete story", "“" + a.title + "” is deleted permanently. This cannot be undone.", "Delete")) return;
  try {
    await mutate([a.id], { purge: true });
    toast("Story deleted.");
  } catch (err) { toast(err.message, true); }
}

function addFeed(scrape = false) {
  const form = h("form", { onsubmit: submit }, [
    field("Address", h("input", { name: "url", type: "url", required: true, placeholder: "https://example.com/feed.xml" })),
    field("Name (optional)", h("input", { name: "title", placeholder: "Leave blank to use the feed’s own title" })),
    h("div", { class: "row" }, [
      h("button", { class: "btn ghost", type: "button", onclick: (e) => { e.preventDefault(); pullTitle(); } }, ["Get title from feed"]),
    ]),
    field("Folder", folderSelect()),
    field("Check for new stories", intervalSelect()),
    field("Stories to keep", keepSelect()),
    h("label", { class: "check" }, [h("input", { type: "checkbox", name: "fulltext" }), h("span", {}, ["When a feed only includes a short summary, download the full article too."])]),
    h("label", { class: "check" }, [h("input", { type: "checkbox", name: "scrape", checked: scrape, onchange: (e) => scrapeBox.hidden = !e.target.checked }), h("span", {}, ["This site has no feed. Collect stories from the page with selectors."])]),
  ]);
  const scrapeBox = h("div", { hidden: scrape ? null : "" }, [
    h("p", { class: "hint" }, ["Simple selectors work: article, .post, h2, a. You can also paste an XPath that starts with //. Leave a box blank if you do not need it."]),
    field("Item", h("input", { name: "item", value: "article" })),
    field("Title", h("input", { name: "title_sel", value: "h2" })),
    field("Link", h("input", { name: "link_sel", value: "a" })),
    field("Content", h("input", { name: "content_sel", placeholder: ".entry" })),
    field("Date", h("input", { name: "date_sel", placeholder: "time" })),
    field("Image", h("input", { name: "image_sel", value: "img" })),
  ]);
  form.append(scrapeBox, h("button", { class: "btn", type: "submit" }, ["Subscribe"]));
  modal("Add a subscription", form);
  async function pullTitle() {
    const url = form.querySelector('[name="url"]').value.trim();
    if (!url) {
      toast("Paste a feed address first.", true);
      return;
    }
    try {
      const data = await api("POST", "/api/feeds/title", { url });
      if (!data.title) {
        toast("That feed did not include a title.", true);
        return;
      }
      form.querySelector('[name="title"]').value = data.title;
      toast("Title filled in from the feed.");
    } catch (err) { toast(err.message, true); }
  }
  async function submit(e) {
    e.preventDefault();
    const fd = new FormData(form);
    const body = Object.fromEntries(fd.entries());
    body.kind = form.querySelector('[name="scrape"]').checked ? "scrape" : "auto";
    body.fulltext = form.querySelector('[name="fulltext"]').checked;
    body.folder_id = body.folder_id || null;
    body.keep_count = body.keep_count === "" ? null : body.keep_count;
    const typed = String(fd.get("url") || "");
    try {
      const data = await api("POST", "/api/feeds", body);
      closeModal();
      await reload();
      if (data.refresh?.error) toast(data.refresh.error, true);
      else {
        let msg = "Subscribed. " + (data.refresh?.added || 0) + " stories loaded.";
        if (data.url && typed && data.url !== typed) msg += " The YouTube channel feed is being used.";
        toast(msg);
      }
      if (data.id) openView({ kind: "feed", feed_id: data.id });
    } catch (err) { toast(err.message, true); }
  }
}
function folderSelect(selected) {
  const s = h("select", { name: "folder_id" }, [h("option", { value: "" }, ["No folder"])]);
  state.folders.forEach((f) => s.append(h("option", { value: f.id, selected: selected === f.id }, [f.name])));
  return s;
}
function intervalSelect(selected) {
  const s = h("select", { name: "update_minutes" });
  INTERVALS.forEach(([v, label]) => s.append(h("option", { value: v, selected: String(selected || 0) === String(v) }, [label])));
  return s;
}
function keepSelect(selected) {
  const s = h("select", { name: "keep_count" });
  const current = selected == null || selected === "" ? "" : String(selected);
  KEEPS.forEach(([v, label]) => s.append(h("option", { value: v, selected: current === String(v) }, [label])));
  return s;
}
function clampNum(n, a, b) {
  return Math.max(a, Math.min(b, n));
}
function applyPanels() {
  const win = document.getElementById("window");
  if (!win) return;
  let saved = null;
  try { saved = JSON.parse(localStorage.getItem("cove-panels") || "null"); } catch { saved = null; }
  const side = clampNum(Number(saved?.side) || 18, 14, 34);
  const list = clampNum(Number(saved?.list) || 32, 22, 48);
  win.style.setProperty("--side-w", side + "%");
  win.style.setProperty("--list-w", list + "%");
  let a = win.querySelector(".split-side");
  let b = win.querySelector(".split-list");
  if (!a) {
    a = h("div", { class: "split split-side", title: "Drag to resize the library" });
    b = h("div", { class: "split split-list", title: "Drag to resize the story list" });
    a.addEventListener("pointerdown", (e) => startSplit(e, "side"));
    b.addEventListener("pointerdown", (e) => startSplit(e, "list"));
    win.append(a, b);
  }
  a.style.left = side + "%";
  b.style.left = (side + list) + "%";
  b.hidden = win.classList.contains("layout-inline");
}
function startSplit(e, which) {
  if (e.button != null && e.button !== 0) return;
  e.preventDefault();
  e.stopPropagation();
  const win = document.getElementById("window");
  const width = win.getBoundingClientRect().width || 1;
  const side = parseFloat(win.style.getPropertyValue("--side-w")) || 18;
  const list = parseFloat(win.style.getPropertyValue("--list-w")) || 32;
  const startX = e.clientX;
  const handle = e.currentTarget;
  handle.classList.add("active");
  handle.setPointerCapture?.(e.pointerId);
  const move = (ev) => {
    const dx = ((ev.clientX - startX) / width) * 100;
    let nextSide = side;
    let nextList = list;
    if (which === "side") nextSide = clampNum(side + dx, 14, 34);
    else nextList = clampNum(list + dx, 22, 48);
    if (nextSide + nextList > 72) {
      if (which === "side") nextList = Math.max(22, 72 - nextSide);
      else nextList = 72 - nextSide;
    }
    win.style.setProperty("--side-w", nextSide + "%");
    win.style.setProperty("--list-w", nextList + "%");
    const a = win.querySelector(".split-side");
    const b = win.querySelector(".split-list");
    if (a) a.style.left = nextSide + "%";
    if (b) b.style.left = (nextSide + nextList) + "%";
  };
  const up = () => {
    handle.classList.remove("active");
    handle.removeEventListener("pointermove", move);
    handle.removeEventListener("pointerup", up);
    localStorage.setItem("cove-panels", JSON.stringify({
      side: parseFloat(win.style.getPropertyValue("--side-w")),
      list: parseFloat(win.style.getPropertyValue("--list-w")),
    }));
  };
  handle.addEventListener("pointermove", move);
  handle.addEventListener("pointerup", up);
}
function feedMenu(feed) {
  const box = h("div", {}, [
    h("p", { class: "hint" }, [feed.url]),
    feed.last_error ? h("p", { class: "hint warn" }, [feed.last_error]) : null,
    h("div", { class: "row" }, [
      h("button", { class: "btn ghost", onclick: () => { closeModal(); markFeedRead(feed); } }, ["Mark all read"]),
      h("button", { class: "btn", onclick: async () => {
        const data = await api("POST", "/api/feeds/" + feed.id + "/refresh");
        closeModal();
        applyCountsLocal(data);
        if (data.feeds) state.feeds = data.feeds;
        await loadArticles(false, false);
        renderChrome();
        toast(data.error ? data.error : ("Added " + (data.added || 0) + " stories."), !!data.error);
      } }, ["Update now"]),
      h("button", { class: "btn ghost", onclick: async () => {
        const data = await api("POST", "/api/feeds/" + feed.id + "/fulltext");
        toast("Filled in " + data.filled + " articles.");
        if (state.view.feed_id === feed.id) loadArticles(false, false);
      } }, ["Fetch full articles"]),
    ]),
    field("Name", h("input", { id: "fn", value: feed.title })),
    field("Folder", folderSelect(feed.folder_id)),
    field("How often to check", intervalSelect(feed.update_minutes || 0)),
    field("Stories to keep", keepSelect(feed.keep_count)),
    h("label", { class: "check" }, [h("input", { id: "ff", type: "checkbox", checked: !!feed.fulltext }), h("span", {}, ["Download full articles when the feed is only a summary."])]),
    h("div", { class: "row" }, [
      h("button", { class: "btn", onclick: save }, ["Save"]),
      h("button", { class: "btn danger", onclick: remove }, ["Unsubscribe"]),
    ]),
  ]);
  modal(feed.title, box);
  async function save() {
    try {
      await api("PATCH", "/api/feeds/" + feed.id, {
        title: document.getElementById("fn").value,
        folder_id: box.querySelector('[name="folder_id"]').value || null,
        update_minutes: box.querySelector('[name="update_minutes"]').value,
        keep_count: box.querySelector('[name="keep_count"]').value,
        fulltext: document.getElementById("ff").checked,
      });
      closeModal();
      await reload();
    } catch (err) { toast(err.message, true); }
  }
  async function remove() {
    if (!await confirmBox("Unsubscribe", "“" + feed.title + "” moves to the trash with its stories hidden. You can restore it.", "Unsubscribe")) return;
    await api("DELETE", "/api/feeds/" + feed.id);
    closeModal();
    await reload();
    if (state.view.feed_id === feed.id) openView({ kind: "unread" });
  }
}

function tagPicker(article) {
  const have = new Set((article.tags || []).map((t) => t.id));
  const box = h("div", {}, [
    ...state.tags.map((t) => h("label", { class: "check" }, [
      h("input", { type: "checkbox", checked: have.has(t.id), onchange: async (e) => {
        const data = await api("POST", "/api/articles/" + article.id + "/tags", { tag_id: t.id, op: e.target.checked ? "add" : "remove" });
        article.tags = data.tags;
        const row = state.articles.find((a) => a.id === article.id);
        if (row) row.tags = data.tags;
        applyCountsLocal(data);
        renderList();
        renderReader();
        renderChrome();
      } }),
      h("span", {}, [t.name]),
    ])),
    h("button", { class: "btn ghost", onclick: async () => {
      const name = await ask("New tag", "Tag name");
      if (!name) return;
      await api("POST", "/api/tags", { name, color: TAG_COLORS[state.tags.length % TAG_COLORS.length] });
      await reload();
      tagPicker(state.current);
    } }, ["New tag"]),
  ]);
  modal("Tags", box);
}

async function showNotes() {
  const data = await api("GET", "/api/notifications");
  const list = data.notifications || [];
  modal("Notices", h("div", {}, [
    list.length ? list.map((n) => h("div", { class: "cardish" }, [
      h("div", {}, [n.message]),
      h("div", { class: "tiny" }, [ago(n.created_at)]),
    ])) : h("p", {}, ["No notices yet. A rule can leave one here when a new story matches."]),
    h("button", { class: "btn ghost", onclick: async () => { await api("POST", "/api/notifications/read"); state.notes = 0; closeModal(); renderChrome(); } }, ["Mark notices read"]),
  ]));
}

function openSettings(tab) {
  let current = tab || "look";
  const pane = h("div", { class: "set-pane" });
  const tabs = [
    ["look", "Appearance"],
    ["account", "Account"],
    ["feeds", "Import & export"],
    ["rules", "Rules"],
    ["filters", "Filters"],
    ["tags", "Tags"],
  ];
  if (state.user.role === "admin") tabs.push(["admin", "Administration"]);
  const nav = h("div", { class: "set-nav" });
  function paintNav() {
    nav.replaceChildren(...tabs.map(([id, label]) => h("button", { class: current === id ? "on" : "", onclick: () => { current = id; paintNav(); paint(); } }, [label])));
  }
  function paint() {
    const map = { look: paneLook, account: paneAccount, feeds: paneOpml, rules: paneRules, filters: paneFilters, tags: paneTags, admin: paneAdmin };
    pane.replaceChildren((map[current] || paneLook)());
  }
  repaintSettings = paint;
  paintNav();
  paint();
  const sheet = h("div", { class: "modal wide", role: "dialog" }, [
    h("header", {}, [h("h2", {}, ["Settings"]), h("button", { class: "icon-btn", onclick: closeModal, "aria-label": "Close" }, [icon("x")])]),
    h("div", { class: "settings" }, [nav, pane]),
  ]);
  const scrim = h("div", { class: "scrim", onclick: (e) => { if (e.target === scrim) closeModal(); } }, [sheet]);
  document.getElementById("modal-root").replaceChildren(scrim);
}

function paneLook() {
  const currentColors = () => Object.assign({}, state.user.theme_colors || THEME_TOKENS.harbor);
  const card = (id) => {
    const src = id === "custom" ? currentColors() : null;
    const colors = src ? [src.canvas, src.shell, src.accent, src.ink] : THEMES[id];
    return h("button", {
      class: "theme-card" + (state.user.theme === id ? " on" : ""),
      "data-id": id,
      onclick: async () => {
        if (id === "custom") {
          const colors = currentColors();
          state.user.theme_colors = colors;
          state.user.theme = "custom";
          applyTheme("custom", colors);
          const data = await api("PATCH", "/api/me", { theme: "custom", theme_colors: colors });
          state.user = data.user;
        } else {
          applyTheme(id);
          state.user.theme = id;
          await api("PATCH", "/api/me", { theme: id });
        }
        repaintSettings?.();
      },
    }, [
      h("div", { class: "swatches" }, colors.map((c) => h("i", { style: "background:" + c }))),
      THEME_NAMES[id],
    ]);
  };
  const from = h("select", {}, Object.keys(THEME_TOKENS).map((id) => h("option", { value: id }, [THEME_NAMES[id]])));
  const colors = currentColors();
  return h("div", {}, [
    h("div", { class: "set-block" }, [
      h("h3", {}, ["Text size"]),
      h("p", { class: "hint" }, ["This changes the size of the text everywhere in FeedCove, and it is saved on your account."]),
      fontSizeButtons(),
    ]),
    h("div", { class: "set-block" }, [
      h("h3", {}, ["Theme"]),
      h("p", { class: "hint" }, ["Harbor is the calm blue default. The others are gray, black, red, and blue-purple, in light and dark. Custom is yours."]),
      h("p", { class: "hint" }, ["Drag the lines between the columns to change their width. The story list starts a bit wider than the library, and all three grow with the window. This browser remembers the widths."]),
      h("div", { class: "themes" }, [...Object.keys(THEMES), "custom"].map(card)),
    ]),
    h("div", { class: "set-block" }, [
      h("h3", {}, ["Custom colors"]),
      h("p", { class: "hint" }, ["Copy a theme to start, then change any color. Those choices are saved on your account. Picking a built-in theme again leaves your custom colors stored, so you can come back to them."]),
      h("div", { class: "row" }, [
        from,
        h("button", { class: "btn ghost", type: "button", onclick: async () => {
          const next = Object.assign({}, THEME_TOKENS[from.value] || THEME_TOKENS.harbor);
          state.user.theme_colors = next;
          state.user.theme = "custom";
          applyTheme("custom", next);
          try {
            const data = await api("PATCH", "/api/me", { theme: "custom", theme_colors: next });
            state.user = data.user;
            repaintSettings?.();
          } catch (err) { toast(err.message, true); }
        } }, ["Copy these colors"]),
      ]),
      h("div", { class: "color-grid" }, THEME_KEYS.map(([key, label]) => h("label", {}, [
        h("input", {
          type: "color",
          value: /^#[0-9a-f]{6}$/i.test(colors[key] || "") ? colors[key] : "#000000",
          "aria-label": label,
          oninput: (e) => {
            const next = currentColors();
            next[key] = e.target.value;
            state.user.theme_colors = next;
            state.user.theme = "custom";
            applyTheme("custom", next);
            document.querySelectorAll(".theme-card").forEach((b) => b.classList.toggle("on", b.dataset.id === "custom"));
            clearTimeout(paneLook._t);
            paneLook._t = setTimeout(async () => {
              try {
                const data = await api("PATCH", "/api/me", { theme: "custom", theme_colors: next });
                state.user = data.user;
              } catch (err) { toast(err.message, true); }
            }, 280);
          },
        }),
        h("span", {}, [label]),
      ]))),
    ]),
    h("div", { class: "set-block" }, [
      h("h3", {}, ["Reading"]),
      h("label", { class: "check" }, [h("input", { type: "checkbox", checked: !!state.user.mark_read_on_open, onchange: (e) => api("PATCH", "/api/me", { mark_read_on_open: e.target.checked }).then(() => { state.user.mark_read_on_open = e.target.checked ? 1 : 0; }) }), h("span", {}, ["Mark a story read when I open it."])]),
      h("label", { class: "check" }, [h("input", { type: "checkbox", checked: !!state.user.skip_duplicates, onchange: (e) => api("PATCH", "/api/me", { skip_duplicates: e.target.checked }).then(() => { state.user.skip_duplicates = e.target.checked ? 1 : 0; }) }), h("span", {}, ["Skip a new story if I already have the same link, or the same title inside one feed."])]),
      h("p", { class: "hint" }, ["Keys: J and K move between stories. S stars. L saves for later. M toggles read. T trashes. R updates the current feed. / jumps to search. ? shows this list."]),
    ]),
  ]);
}
function paneAccount() {
  const form = h("form", { onsubmit: async (e) => {
    e.preventDefault();
    const fd = new FormData(form);
    try {
      const data = await api("PATCH", "/api/me", { display_name: fd.get("display_name"), email: fd.get("email") });
      state.user = data.user;
      toast("Profile saved.");
      renderChrome();
    } catch (err) { toast(err.message, true); }
  } }, [
    field("Name", h("input", { name: "display_name", value: state.user.display_name })),
    field("Email", h("input", { name: "email", type: "email", value: state.user.email })),
    h("p", { class: "tiny" }, ["Username: " + state.user.username + (state.user.role === "admin" ? " · administrator" : "")]),
    h("button", { class: "btn", type: "submit" }, ["Save profile"]),
  ]);
  const pw = h("form", { onsubmit: async (e) => {
    e.preventDefault();
    const fd = new FormData(pw);
    try {
      await api("POST", "/api/me/password", { current: fd.get("current"), password: fd.get("password") });
      toast("Password changed.");
      pw.reset();
    } catch (err) { toast(err.message, true); }
  } }, [
    h("h3", {}, ["Change password"]),
    field("Current password", h("input", { name: "current", type: "password", required: true })),
    field("New password", h("input", { name: "password", type: "password", required: true, minlength: "8" })),
    h("button", { class: "btn ghost", type: "submit" }, ["Update password"]),
  ]);
  return h("div", {}, [form, pw]);
}
function automationTools() {
  return h("div", { class: "cardish" }, [
    h("h3", {}, ["Save and restore rules and filters"]),
    h("p", { class: "hint" }, ["Rules and filters are saved together in one JSON file. Download it to keep a copy, or to bring the same rules and filters into another FeedCove site. Import adds to what you already have. It does not delete or replace existing rules or filters."]),
    h("a", { class: "btn", href: "/api/rules-filters.json", download: "feedcove-rules-filters.json" }, ["Download rules and filters"]),
    field("Import a FeedCove JSON file", h("input", { type: "file", accept: ".json,application/json", onchange: importAutomation })),
  ]);
}
async function importAutomation(e) {
  const file = e.target.files?.[0];
  e.target.value = "";
  if (!file) return;
  try {
    const data = await sendFileInPieces("/api/rules-filters", file);
    await reload();
    const skipped = (data.skipped || []).length ? " Skipped: " + data.skipped.join(" ") : "";
    toast("Added " + data.rules + " rules and " + data.filters + " filters." + skipped, !!(data.skipped || []).length);
  } catch (err) { toast(err.message, true); }
}
function confirmWipeLibrary() {
  const input = h("input", { type: "text", autocomplete: "off", placeholder: "DELETE", "aria-label": "Type DELETE to confirm" });
  const form = h("form", { onsubmit: async (e) => {
    e.preventDefault();
    if (input.value.trim() !== "DELETE") {
      toast("Type DELETE in the box. Nothing was removed.", true);
      return;
    }
    try {
      await api("POST", "/api/library/delete", { confirm: "DELETE" });
      state.view = { kind: "unread", q: "" };
      state.current = null;
      state.selected = null;
      state.articles = [];
      await reload();
      closeModal();
      await loadArticles(false, false);
      renderReader();
      toast("Feeds, folders, and their stories were deleted.");
    } catch (err) { toast(err.message, true); }
  } }, [
    h("p", {}, ["This permanently deletes every feed and every folder in your library, including feeds already in the trash. Stories that came from those feeds are deleted too."]),
    h("p", {}, ["Your account stays. Rules, filters, and tags stay. This cannot be undone."]),
    field("Type DELETE to confirm", input),
    h("div", { class: "row" }, [
      h("button", { class: "btn danger", type: "submit" }, ["Delete all feeds and folders"]),
      h("button", { class: "btn ghost", type: "button", onclick: closeModal }, ["Cancel"]),
    ]),
  ]);
  modal("Delete your whole library?", form);
}
function paneOpml() {
  return h("div", {}, [
    h("div", { class: "set-block" }, [
      h("h3", {}, ["OPML Export"]),
      h("p", { class: "hint" }, ["OPML is a file that lists subscriptions. Download yours to take them to another reader."]),
      h("a", { class: "btn", href: "/api/opml" }, ["Download my subscriptions"]),
    ]),
    h("div", { class: "set-block" }, [
      h("h3", {}, ["OPML Import"]),
      h("p", { class: "hint" }, ["Bring a subscription list in from another reader. FeedCove adds those feeds, then checks them on its own using each feed’s interval."]),
      h("input", { type: "file", accept: ".opml,.xml,text/xml", "aria-label": "OPML file", onchange: async (e) => {
        const file = e.target.files?.[0];
        e.target.value = "";
        if (!file) return;
        try {
          const data = await sendFileInPieces("/api/opml", file);
          await reload();
          toast("Imported " + data.imported_feeds + " feeds.");
        } catch (err) { toast(err.message, true); }
      } }),
    ]),
    h("div", { class: "set-block" }, [
      h("div", { class: "cardish" }, [
        h("h3", {}, ["Delete every feed and folder"]),
        h("p", { class: "hint" }, ["This removes your whole library: every folder, every feed, and the stories that came from them, including anything already in the trash. Your account, rules, filters, and tags stay. Nothing is deleted until you confirm on the next screen."]),
        h("button", { class: "btn danger", type: "button", onclick: confirmWipeLibrary }, ["Delete all feeds and folders"]),
      ]),
    ]),
  ]);
}
function paneRules() {
  const list = h("div", {}, state.rules.map((r) => h("div", { class: "cardish" }, [
    h("h3", {}, [r.name, r.enabled ? "" : " (off)"]),
    h("p", { class: "tiny" }, [describeRule(r)]),
    h("div", { class: "row" }, [
      h("button", { class: "btn ghost", onclick: () => editRule(r) }, ["Edit"]),
      h("button", { class: "btn ghost", onclick: async () => { await api("DELETE", "/api/rules/" + r.id); await reload(); } }, ["Delete"]),
    ]),
  ])));
  return h("div", {}, [
    h("p", { class: "hint" }, ["Rules run when a new story arrives. They can tag it, star it, save it for later, mark it read, email it to you, leave a notice, throw it in the trash, or skip it entirely. Regular expressions are optional."]),
    list,
    h("button", { class: "btn", onclick: () => editRule(null) }, ["New rule"]),
    h("button", { class: "btn ghost", onclick: async () => {
      const data = await api("POST", "/api/rules/apply");
      toast("Updated " + data.updated + " stories already in the library. Email and skip actions only happen on new stories.");
      await reload();
    } }, ["Run on stories I already have"]),
    automationTools(),
  ]);
}
function describeRule(r) {
  const spec = r.spec || {};
  const cond = (spec.conditions || []).map((c) => c.field + " " + c.op + " “" + c.value + "”").join(spec.match === "any" ? " or " : " and ");
  const acts = (spec.actions || []).map((a) => a.type + (a.value ? " " + a.value : "")).join(", ");
  return (spec.regex ? "Regex. " : "") + cond + " → " + acts;
}
function editRule(rule) {
  const spec = rule?.spec || { match: "all", regex: false, conditions: [{ field: "title", op: "contains", value: "" }], actions: [{ type: "tag", value: "" }] };
  const draft = JSON.parse(JSON.stringify(spec));
  const name = h("input", { value: rule?.name || "" });
  const box = h("div");
  function rowCond(c, i) {
    return h("div", { class: "row" }, [
      selectEl(["title", "content", "author", "url", "language", "feed"], c.field, (v) => { c.field = v; }),
      draft.regex ? null : selectEl(["contains", "not_contains", "equals", "starts", "ends"], c.op, (v) => { c.op = v; }),
      h("input", { value: c.value, placeholder: draft.regex ? "pattern" : "words", oninput: (e) => { c.value = e.target.value; } }),
      h("button", { class: "icon-btn", type: "button", onclick: () => { draft.conditions.splice(i, 1); paint(); } }, [icon("x")]),
    ]);
  }
  function rowAct(a, i) {
    return h("div", { class: "row" }, [
      selectEl(["tag", "mark_read", "star", "later", "trash", "notify", "forward", "exclude"], a.type, (v) => { a.type = v; paint(); }),
      ["tag", "notify"].includes(a.type) ? h("input", { value: a.value || "", placeholder: a.type === "tag" ? "tag name" : "note", oninput: (e) => { a.value = e.target.value; } }) : null,
      h("button", { class: "icon-btn", type: "button", onclick: () => { draft.actions.splice(i, 1); paint(); } }, [icon("x")]),
    ]);
  }
  function paint() {
    box.replaceChildren(
      field("Name", name),
      h("label", { class: "check" }, [h("input", { type: "checkbox", checked: !!draft.regex, onchange: (e) => { draft.regex = e.target.checked; paint(); } }), h("span", {}, ["Use regular expressions (advanced). Leave this off for plain words."])]),
      field("Match", selectEl(["all", "any"], draft.match, (v) => { draft.match = v; })),
      h("p", { class: "tiny" }, ["If"]),
      ...draft.conditions.map(rowCond),
      h("button", { class: "btn ghost", type: "button", onclick: () => { draft.conditions.push({ field: "title", op: "contains", value: "" }); paint(); } }, ["Add condition"]),
      h("p", { class: "tiny" }, ["Then"]),
      ...draft.actions.map(rowAct),
      h("button", { class: "btn ghost", type: "button", onclick: () => { draft.actions.push({ type: "star", value: "" }); paint(); } }, ["Add action"]),
      h("div", { class: "row" }, [h("button", { class: "btn", onclick: save }, ["Save rule"])]),
    );
  }
  async function save() {
    try {
      const body = { name: name.value, enabled: 1, spec: draft };
      if (rule) await api("PATCH", "/api/rules/" + rule.id, body);
      else await api("POST", "/api/rules", body);
      await reload();
      openSettings("rules");
      toast("Rule saved.");
    } catch (err) { toast(err.message, true); }
  }
  paint();
  modal(rule ? "Edit rule" : "New rule", box, true);
}
function selectEl(options, value, on) {
  const s = h("select", { onchange: (e) => on(e.target.value) });
  options.forEach((o) => s.append(h("option", { value: o, selected: o === value }, [o.replaceAll("_", " ")])));
  return s;
}
function paneFilters() {
  return h("div", {}, [
    h("p", { class: "hint" }, ["Filters decide which new stories are kept. “Remove” drops a story that matches. If you turn on any “keep” filter, a new story must match at least one of them. Plain words are the default. Turn on regular expressions only if you want them."]),
    ...state.filters.map((f) => h("div", { class: "cardish" }, [
      h("h3", {}, [f.name, f.enabled ? "" : " (off)"]),
      h("p", { class: "tiny" }, [(f.mode === "keep" ? "Keep" : "Remove") + " when " + f.field + " matches “" + f.pattern + "”" + (f.use_regex ? " (regex)" : "")]),
      h("button", { class: "btn ghost", onclick: async () => { await api("DELETE", "/api/filters/" + f.id); await reload(); } }, ["Delete"]),
    ])),
    filterForm(),
    h("button", { class: "btn ghost", onclick: async () => {
      const data = await api("POST", "/api/filters/apply");
      toast("Moved " + data.trashed + " matching stories to the trash.");
      await reload();
      loadArticles(false, false);
    } }, ["Move matching stories to the trash"]),
    automationTools(),
  ]);
}
function filterForm() {
  const f = h("form", { class: "cardish", onsubmit: async (e) => {
    e.preventDefault();
    const fd = new FormData(f);
    try {
      await api("POST", "/api/filters", {
        name: fd.get("name"),
        pattern: fd.get("pattern"),
        mode: fd.get("mode"),
        field: fd.get("field"),
        use_regex: f.querySelector('[name="use_regex"]').checked,
        enabled: 1,
        feed_id: fd.get("feed_id") || null,
      });
      await reload();
      toast("Filter saved.");
    } catch (err) { toast(err.message, true); }
  } }, [
    h("h3", {}, ["New filter"]),
    field("Name", h("input", { name: "name", required: true })),
    field("Keep or remove", h("select", { name: "mode" }, [h("option", { value: "remove" }, ["Remove matches"]), h("option", { value: "keep" }, ["Only keep matches"])])),
    field("Look in", h("select", { name: "field" }, ["title", "content", "author", "language", "url"].map((x) => h("option", { value: x }, [x])))),
    field("Words or pattern", h("input", { name: "pattern", required: true })),
    field("Only this feed", feedSelect()),
    h("label", { class: "check" }, [h("input", { type: "checkbox", name: "use_regex" }), h("span", {}, ["Treat the text as a regular expression."])]),
    h("button", { class: "btn", type: "submit" }, ["Add filter"]),
  ]);
  return f;
}
function feedSelect() {
  const s = h("select", { name: "feed_id" }, [h("option", { value: "" }, ["All feeds"])]);
  state.feeds.forEach((f) => s.append(h("option", { value: f.id }, [f.title])));
  return s;
}
function paneTags() {
  return h("div", {}, [
    ...state.tags.map((t) => h("div", { class: "row cardish" }, [
      h("i", { class: "dot", style: "background:" + t.color }),
      h("strong", {}, [t.name]),
      h("span", { class: "tiny" }, [String(state.tagCounts[t.id] || 0) + " stories"]),
      h("button", { class: "btn ghost", onclick: async () => { await api("DELETE", "/api/tags/" + t.id); await reload(); } }, ["Delete"]),
    ])),
    h("form", { class: "row", onsubmit: async (e) => {
      e.preventDefault();
      const fd = new FormData(e.target);
      await api("POST", "/api/tags", { name: fd.get("name"), color: fd.get("color") });
      e.target.reset();
      await reload();
    } }, [
      h("input", { name: "name", placeholder: "New tag", required: true }),
      h("select", { name: "color" }, TAG_COLORS.map((c) => h("option", { value: c }, [c]))),
      h("button", { class: "btn", type: "submit" }, ["Add"]),
    ]),
  ]);
}
function paneAdmin() {
  const s = state.settings || {};
  let usersBox = h("div", {}, ["Loading people…"]);
  const wrap = h("div", {}, [
    h("p", { class: "hint" }, ["These controls affect everyone who uses this FeedCove site."]),
    h("form", { onsubmit: saveAdmin }, [
      field("Site name", h("input", { name: "site_name", value: s.site_name || "FeedCove" })),
      field("How often to check feeds, unless a feed has its own schedule (minutes)", h("input", { name: "default_update_minutes", type: "number", min: "5", value: s.default_update_minutes || 60 })),
      field("Stories to keep for each feed, unless that feed has its own number. Use 0 for no limit.", h("input", { name: "keep_articles", type: "number", min: "0", max: "5000", value: s.keep_articles ?? 40 })),
      field("Email address FeedCove sends from", h("input", { name: "mail_from", value: s.mail_from || "" })),
      h("label", { class: "check" }, [h("input", { type: "checkbox", name: "registration_enabled", checked: !!s.registration_enabled }), h("span", {}, ["Let visitors create their own accounts."])]),
      h("label", { class: "check" }, [h("input", { type: "checkbox", name: "allow_private_feeds", checked: !!s.allow_private_feeds }), h("span", {}, ["Allow feeds on the home network (192.168…, 10…, and so on). Link-local and cloud metadata addresses stay blocked."])]),
      h("label", { class: "check" }, [h("input", { type: "checkbox", name: "proxy_x_videos", checked: s.proxy_x_videos !== false }), h("span", {}, ["Load X videos through this server. Turn this off to save bandwidth. The browser then tries to load the video itself, which X often refuses."])]),
      h("button", { class: "btn", type: "submit" }, ["Save site settings"]),
    ]),
    h("h3", {}, ["Automatic updates"]),
    cronHelp(s.cron_key || ""),
    h("h3", {}, ["People"]),
    usersBox,
    h("h3", {}, ["Create an account"]),
    adminCreateForm(),
  ]);
  api("GET", "/api/admin/users").then((data) => {
    usersBox.replaceChildren(h("table", {}, [
      h("tr", {}, ["Name", "Username", "Role", ""].map((x) => h("th", {}, [x]))),
      ...(data.users || []).map((u) => h("tr", {}, [
        h("td", {}, [u.display_name, h("div", { class: "tiny" }, [u.email])]),
        h("td", {}, [u.username]),
        h("td", {}, [u.role + (u.is_active ? "" : " (off)")]),
        h("td", {}, [
          h("button", { class: "btn ghost", onclick: () => setUserPassword(u) }, ["Set password"]),
          h("button", { class: "btn ghost", onclick: () => resetUser(u) }, ["Random"]),
        ]),
      ])),
    ]));
  }).catch((err) => { usersBox.textContent = err.message; });
  return wrap;
  async function saveAdmin(e) {
    e.preventDefault();
    const fd = new FormData(e.target);
    try {
      const data = await api("PATCH", "/api/admin/settings", {
        site_name: fd.get("site_name"),
        default_update_minutes: Number(fd.get("default_update_minutes")),
        keep_articles: Number(fd.get("keep_articles")),
        mail_from: fd.get("mail_from"),
        registration_enabled: e.target.querySelector('[name="registration_enabled"]').checked,
        allow_private_feeds: e.target.querySelector('[name="allow_private_feeds"]').checked,
        proxy_x_videos: e.target.querySelector('[name="proxy_x_videos"]').checked,
      });
      state.settings = data.settings;
      toast("Saved.");
    } catch (err) { toast(err.message, true); }
  }
}
function adminCreateForm() {
  return h("form", { class: "cardish", onsubmit: async (e) => {
    e.preventDefault();
    const fd = new FormData(e.target);
    try {
      const data = await api("POST", "/api/admin/users", {
        username: fd.get("username"),
        email: fd.get("email"),
        display_name: fd.get("display_name"),
        role: fd.get("role"),
        email_password: e.target.querySelector('[name="email_password"]').checked,
      });
      modal("Account created", h("div", {}, [
        h("p", {}, [data.mail_note]),
        h("div", { class: "passbox" }, [data.password]),
        h("button", { class: "btn", onclick: () => openSettings("admin") }, ["Done"]),
      ]));
    } catch (err) { toast(err.message, true); }
  } }, [
    field("Name", h("input", { name: "display_name" })),
    field("Username", h("input", { name: "username", required: true })),
    field("Email", h("input", { name: "email", type: "email", required: true })),
    field("Role", h("select", { name: "role" }, [h("option", { value: "user" }, ["Regular reader"]), h("option", { value: "admin" }, ["Administrator"])])),
    h("label", { class: "check" }, [h("input", { type: "checkbox", name: "email_password", checked: true }), h("span", {}, ["Email them the password. If email is not set up, the password is still shown to you once."])]),
    h("button", { class: "btn", type: "submit" }, ["Create account"]),
  ]);
}
function cronHelp(key) {
  const origin = location.origin.replace(/\/$/, "");
  const url = origin + "/cron?key=" + encodeURIComponent(key || "");
  const fileCmd = "php /path/to/feedcove/bin/cron.php";
  const fileLine = "*/15 * * * * php /path/to/feedcove/bin/cron.php";
  const webLine = '*/15 * * * * curl -fsS "' + url + '"';
  return h("div", { id: "cron-help" }, [
    h("p", { class: "hint" }, ["While FeedCove is open it checks feeds on its own, using each feed’s interval or the default above. A schedule is only needed if you want new stories collected while nobody has the site open. You only need one of the two jobs below, about every 15 minutes."]),
    h("h4", {}, ["Option 1. A command on the server"]),
    h("p", { class: "hint" }, ["Use this when you can schedule a command on the same computer that stores FeedCove. Replace /path/to/feedcove with the folder that contains the bin folder and config.php. The account that runs the command must be allowed to read config.php and to write the data folder."]),
    h("p", { class: "tiny" }, ["Try it once, from that folder’s parent, to see that it works:"]),
    h("div", { class: "passbox" }, [fileCmd]),
    h("p", { class: "tiny" }, ["On Linux, schedule it by running crontab -e and adding this line. The five numbers mean “every 15 minutes, every hour, every day.”"]),
    h("div", { class: "passbox" }, [fileLine]),
    h("h4", {}, ["Option 2. A private web address"]),
    h("p", { class: "hint" }, ["Use this when a schedule can open a web address but cannot run PHP. This is the full address, with the secret key already filled in. Treat it like a password. Anyone who has it can make your server download feeds."]),
    h("div", { class: "passbox" }, [url]),
    h("div", { class: "row" }, [
      h("button", { class: "btn ghost", type: "button", onclick: () => copyLink(url) }, ["Copy address"]),
    ]),
    h("p", { class: "tiny" }, ["The same Linux schedule, using that address:"]),
    h("div", { class: "passbox" }, [webLine]),
    h("p", { class: "hint" }, ["The key on its own, if a tool asks for it separately:"]),
    h("div", { class: "passbox" }, [key || ""]),
    h("button", { class: "btn ghost", type: "button", onclick: async () => {
      const data = await api("POST", "/api/admin/cron-key");
      state.settings = state.settings || {};
      state.settings.cron_key = data.cron_key;
      document.getElementById("cron-help")?.replaceWith(cronHelp(data.cron_key));
      toast("New key saved. The old address stopped working. Update the schedule with the new one.");
    } }, ["Make a new key"]),
    h("p", { class: "tiny" }, ["A new key turns off the old address. Copy the new address into the schedule after you make one."]),
  ]);
}
async function setUserPassword(u) {
  const input = h("input", { type: "text", autocomplete: "new-password", minlength: "8", required: true, placeholder: "At least 8 characters" });
  const mail = h("input", { type: "checkbox" });
  const form = h("form", { onsubmit: async (e) => {
    e.preventDefault();
    try {
      const data = await api("POST", "/api/admin/users/" + u.id + "/password", {
        password: input.value,
        email_password: mail.checked,
      });
      toast(data.mail_note || "Password saved.", !data.mailed && mail.checked);
      closeModal();
    } catch (err) { toast(err.message, true); }
  } }, [
    h("p", {}, ["Choose a password for " + u.username + ". They can change it later from their own profile."]),
    field("New password", input),
    h("label", { class: "check" }, [mail, h("span", {}, ["Also email them this password"])]),
    h("div", { class: "row" }, [
      h("button", { class: "btn", type: "submit" }, ["Save password"]),
      h("button", { class: "btn ghost", type: "button", onclick: () => resetUser(u) }, ["Make a random one instead"]),
    ]),
  ]);
  modal("Set password", form);
}
async function resetUser(u) {
  if (!await confirmBox("New password", "Create a new random password for " + u.username + "?", "Reset password")) return;
  const data = await api("POST", "/api/admin/users/" + u.id + "/password");
  modal("New password", h("div", {}, [
    h("p", {}, [data.mail_note]),
    h("div", { class: "passbox" }, [data.password]),
    h("button", { class: "btn", onclick: closeModal }, ["Done"]),
  ]));
}

function help() {
  const rows = [
    ["J / K", "Next or previous story"],
    ["S", "Star"],
    ["L", "Read later"],
    ["M", "Mark read or unread"],
    ["T", "Move to trash"],
    ["R", "Update the feed you are reading"],
    ["/", "Search"],
    ["?", "This list"],
    ["Esc", "Close a panel"],
  ];
  modal("Keyboard", h("table", {}, rows.map(([k, v]) => h("tr", {}, [h("td", {}, [h("kbd", {}, [k])]), h("td", {}, [v])]))));
}

document.addEventListener("keydown", (e) => {
  if (e.key === "Escape") {
    if (document.getElementById("modal-root").childElementCount) { closeModal(); return; }
  }
  const typing = e.target.closest("input, textarea, select");
  if (typing) {
    if (e.key === "Escape") e.target.blur();
    return;
  }
  const k = e.key.toLowerCase();
  if (k === "?") { help(); return; }
  if (k === "/") { e.preventDefault(); document.getElementById("q")?.focus(); return; }
  if (!state.user) return;
  if (k === "j" || e.key === "ArrowDown") { e.preventDefault(); move(1); }
  else if (k === "k" || e.key === "ArrowUp") { e.preventDefault(); move(-1); }
  else if (k === "s") actSelected((a) => mutate([a.id], { star: !a.is_starred }));
  else if (k === "l") actSelected((a) => mutate([a.id], { later: !a.is_later }));
  else if (k === "m") actSelected((a) => mutate([a.id], { read: !a.is_read }));
  else if (k === "t") actSelected((a) => mutate([a.id], { trash: true }));
  else if (k === "r") refreshCurrent();
});
function move(dir) {
  if (!state.articles.length) return;
  let i = state.articles.findIndex((a) => a.id === state.selected);
  i = i < 0 ? 0 : Math.min(state.articles.length - 1, Math.max(0, i + dir));
  const a = state.articles[i];
  openArticle(a.id, true);
  document.querySelector('.story[data-id="' + a.id + '"]')?.scrollIntoView({ block: "nearest" });
}
function actSelected(fn) {
  const a = state.articles.find((x) => x.id === state.selected) || state.current;
  if (a) fn(a);
}
async function refreshCurrent() {
  if (state.view.kind === "feed" && state.view.feed_id) {
    const data = await api("POST", "/api/feeds/" + state.view.feed_id + "/refresh");
    applyCountsLocal(data);
    if (data.feeds) state.feeds = data.feeds;
    await loadArticles(false, false);
    renderChrome();
    toast(data.error || ("Added " + (data.added || 0)));
  } else refreshDue();
}

boot();
