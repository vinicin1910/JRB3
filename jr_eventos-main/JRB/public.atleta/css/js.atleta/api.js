// api-frontend.js - Substitui o api.js original
const API_BASE = ""; // Remove localhost:4000

async function apiGet(path) {
    const r = await fetch(`api.php?path=${path.replace('/', '')}`);
    if (!r.ok) throw new Error('Erro ao carregar: ' + path);
    return r.json();
}

async function apiPost(path, data) {
    const r = await fetch(`api.php?path=${path.replace('/', '')}`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data)
    });
    return r.json();
}