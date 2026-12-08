@extends('layouts.app')

@section('title', 'API Response')

@section('content')
    <div class="page-head">
        <span class="pill">sanvalabs/api-response</span>
        <h1>API Response</h1>
        <p>Call real API endpoints of this app and see that every answer, success or error, comes back in the same JSON shape.</p>
    </div>

    <div class="api-layout">
        <div class="endpoints">
            <section class="card">
                <h2>Success</h2>
                <p class="lead">Returned with <code>$this->success()</code> and <code>$this->created()</code></p>

                <div class="endpoint">
                    <div class="endpoint-line">
                        <span class="method get">GET</span>
                        <code>/api/posts?page=</code>
                        <input class="input input-sm mono" type="number" min="1" value="1" id="page" aria-label="Page">
                        <button class="btn btn-sm" data-send="GET" data-url="/api/posts?page={page}">Send</button>
                    </div>
                    <p class="hint">Paginated: posts go in <code>data</code>, page details in <code>meta</code></p>
                </div>

                <div class="endpoint">
                    <div class="endpoint-line">
                        <span class="method post">POST</span>
                        <code>/api/posts</code>
                        <input class="input input-sm" type="text" id="new-title" value="Hello API" aria-label="Title">
                        <button class="btn btn-sm" data-send="POST" data-url="/api/posts" data-body="new-title">Send</button>
                    </div>
                    <p class="hint">Creates a post: <strong>201</strong>. Empty or too short title: <strong>422</strong> with <code>errors</code></p>
                </div>

                <div class="endpoint">
                    <div class="endpoint-line">
                        <span class="method get">GET</span>
                        <code>/api/ping</code>
                        <span class="spacer"></span>
                        <button class="btn btn-sm" data-send="GET" data-url="/api/ping">Send</button>
                    </div>
                    <p class="hint">A route closure using the <code>response()->success()</code> macro</p>
                </div>
            </section>

            <section class="card">
                <h2>Errors</h2>
                <p class="lead">Thrown by Laravel and formatted by the package, no extra code in the routes</p>

                <div class="endpoint">
                    <div class="endpoint-line">
                        <span class="method get">GET</span>
                        <code>/api/posts/</code>
                        <input class="input input-sm mono" type="number" min="1" value="99999" id="post-id" aria-label="Post ID">
                        <button class="btn btn-sm" data-send="GET" data-url="/api/posts/{post-id}">Send</button>
                    </div>
                    <p class="hint"><code>findOrFail()</code>: a missing ID gives <strong>404</strong>, the model name stays hidden</p>
                </div>

                <div class="endpoint">
                    <div class="endpoint-line">
                        <span class="method get">GET</span>
                        <code>/api/posts/search?q=</code>
                        <input class="input input-sm" type="text" id="query" value="nothing" aria-label="Search">
                        <button class="btn btn-sm" data-send="GET" data-url="/api/posts/search?q={query}">Send</button>
                    </div>
                    <p class="hint"><code>$this->notFound()</code> with a custom message</p>
                </div>

                @foreach ([
                    ['/api/me', '<code>auth</code> middleware without a login: <strong>401</strong>'],
                    ['/api/admin', '<code>abort(403, ...)</code>: <strong>403</strong>'],
                    ['/api/not-a-route', 'A URL that does not exist: <strong>404</strong>'],
                    ['/api/crash', 'An exception: <strong>500</strong>. The real message shows only while <code>APP_DEBUG=true</code>'],
                ] as [$url, $hint])
                    <div class="endpoint">
                        <div class="endpoint-line">
                            <span class="method get">GET</span>
                            <code>{{ $url }}</code>
                            <span class="spacer"></span>
                            <button class="btn btn-sm" data-send="GET" data-url="{{ $url }}">Send</button>
                        </div>
                        <p class="hint">{!! $hint !!}</p>
                    </div>
                @endforeach
            </section>
        </div>

        <section class="card response-card">
            <div class="response-head">
                <h2>Response</h2>
                <span id="status" class="status">Not sent yet</span>
            </div>
            <p id="request-line" class="hint mono">Press Send on any endpoint</p>
            <pre class="code" id="output"><span class="c">// The JSON response shows here</span></pre>

            <h2 style="margin-top: 24px">Controller</h2>
            <p class="lead">app/Http/Controllers/Api/PostController.php</p>
            <pre class="code"><span class="k">use ApiResponse;</span>

public function index()
{
    return $this->success(
        Post::latest('id')->paginate(3),
        'Posts loaded'
    );
}

public function show(int $id)
{
    return $this->success(Post::findOrFail($id));
}</pre>
        </section>
    </div>

    <style>
        .api-layout { display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr); gap: 20px; align-items: start; }
        @media (max-width: 900px) { .api-layout { grid-template-columns: 1fr; } }
        .response-card { position: sticky; top: 80px; }
        @media (max-width: 900px) { .response-card { position: static; } }

        .endpoint { padding: 12px 0; border-top: 1px solid var(--border); }
        .endpoint-line { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .endpoint-line code { font-size: .88rem; }
        .endpoint .hint { margin: 6px 0 0; }
        .spacer { flex: 1; }
        .method { font-family: var(--mono); font-size: .72rem; font-weight: 700; padding: 2px 8px; border-radius: 6px; }
        .method.get { background: var(--accent-soft); color: var(--accent); }
        .method.post { background: #fff4e5; color: #b54708; }
        @media (prefers-color-scheme: dark) { .method.post { background: #3a2a10; color: #fdb022; } }

        .input-sm { width: auto; flex: 1; min-width: 80px; padding: 6px 10px; font-size: .9rem; }
        .input-sm[type=number] { flex: 0 0 90px; }
        .btn-sm { padding: 6px 14px; font-size: .88rem; }

        .response-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; }
        .status { font-family: var(--mono); font-size: .85rem; font-weight: 700; padding: 3px 10px; border-radius: 999px; background: var(--surface-2); color: var(--muted); }
        .status.ok { background: var(--success-soft); color: var(--success); }
        .status.fail { background: var(--error-soft); color: var(--error); }
        #request-line { margin: 8px 0 10px; word-break: break-all; }
        #output { min-height: 220px; max-height: 480px; white-space: pre-wrap; word-break: break-word; }
        .code .s { color: #fde68a; }
        .code .n { color: #93c5fd; }
        .code .b { color: #f9a8d4; }
    </style>

    <script>
        const output = document.getElementById('output');
        const status = document.getElementById('status');
        const requestLine = document.getElementById('request-line');

        // Colors JSON for display. Text is escaped first.
        function highlight(json) {
            const escaped = json.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

            return escaped.replace(/("(?:\\.|[^"\\])*"(\s*:)?|\b(?:true|false|null)\b|-?\d+(?:\.\d+)?)/g, (match, _s, colon) => {
                if (colon) return `<span class="k">${match}</span>`;
                if (match.startsWith('"')) return `<span class="s">${match}</span>`;
                if (/true|false|null/.test(match)) return `<span class="b">${match}</span>`;
                return `<span class="n">${match}</span>`;
            });
        }

        document.querySelectorAll('[data-send]').forEach((button) => {
            button.addEventListener('click', async () => {
                const method = button.dataset.send;
                const url = button.dataset.url.replace(/\{([\w-]+)\}/g, (_, id) => encodeURIComponent(document.getElementById(id).value));
                const options = { method, headers: { Accept: 'application/json' } };

                if (button.dataset.body) {
                    options.headers['Content-Type'] = 'application/json';
                    options.body = JSON.stringify({ title: document.getElementById(button.dataset.body).value });
                }

                requestLine.textContent = `${method} ${url}${options.body ? '  ' + options.body : ''}`;
                status.textContent = '…';
                status.className = 'status';

                try {
                    const response = await fetch(url, options);
                    const text = await response.text();

                    status.textContent = `${response.status} ${response.statusText}`;
                    status.className = 'status ' + (response.ok ? 'ok' : 'fail');

                    if (! text) {
                        output.innerHTML = '<span class="c">// No body</span>';
                    } else {
                        try {
                            output.innerHTML = highlight(JSON.stringify(JSON.parse(text), null, 2));
                        } catch {
                            output.textContent = text.slice(0, 2000);
                        }
                    }
                } catch (error) {
                    status.textContent = 'Network error';
                    status.className = 'status fail';
                    output.textContent = String(error);
                }
            });
        });
    </script>
@endsection
