<div class="container mt-4">
			<div class="row">
				<div class="col-12">

					<div class="accordion mb-4" id="accordion-1">
						<div class="accordion-item">
							<h2 class="accordion-header" id="heading-php">
								<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-php" aria-expanded="false" aria-controls="collapse-php">
									<svg class="svg-inline--fa fa-php fa-lg fa-fw me-2 text-secondary" aria-hidden="true" focusable="false" data-prefix="fab" data-icon="php" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" data-fa-i2svg=""><path fill="currentColor" d="M320 104.5c171.4 0 303.2 72.2 303.2 151.5S491.3 407.5 320 407.5c-171.4 0-303.2-72.2-303.2-151.5S148.7 104.5 320 104.5m0-16.8C143.3 87.7 0 163 0 256s143.3 168.3 320 168.3S640 349 640 256 496.7 87.7 320 87.7zM218.2 242.5c-7.9 40.5-35.8 36.3-70.1 36.3l13.7-70.6c38 0 63.8-4.1 56.4 34.3zM97.4 350.3h36.7l8.7-44.8c41.1 0 66.6 3 90.2-19.1 26.1-24 32.9-66.7 14.3-88.1-9.7-11.2-25.3-16.7-46.5-16.7h-70.7L97.4 350.3zm185.7-213.6h36.5l-8.7 44.8c31.5 0 60.7-2.3 74.8 10.7 14.8 13.6 7.7 31-8.3 113.1h-37c15.4-79.4 18.3-86 12.7-92-5.4-5.8-17.7-4.6-47.4-4.6l-18.8 96.6h-36.5l32.7-168.6zM505 242.5c-8 41.1-36.7 36.3-70.1 36.3l13.7-70.6c38.2 0 63.8-4.1 56.4 34.3zM384.2 350.3H421l8.7-44.8c43.2 0 67.1 2.5 90.2-19.1 26.1-24 32.9-66.7 14.3-88.1-9.7-11.2-25.3-16.7-46.5-16.7H417l-32.8 168.7z"></path></svg><!-- <i class="fab fa-php fa-lg fa-fw me-2 text-secondary"></i> Font Awesome fontawesome.com --> PHP
								</button>
							</h2>
							<div id="collapse-php" class="accordion-collapse collapse" aria-labelledby="heading-php" style="">
								<div class="accordion-body">
									<h3 class="text-secondary fw-light h5">phpinfo</h3>
									<p><a href="#" data-bs-toggle="modal" data-bs-target="#modal-phpinfo">phpinfo</a> shows the current PHP configuration of the host localhost:8888.</p>
									<h3 class="text-secondary fw-light h5">PHP-Caches</h3>
									<ul>
										<li>APC (not loaded)
																					</li><li>OPcache (not loaded)</li>
																			</ul>
								</div>
							</div>
						</div>

						<div class="accordion-item">
							<h2 class="accordion-header" id="heading-mysql">
								<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-mysql" aria-expanded="false" aria-controls="collapse-mysql">
									<svg class="svg-inline--fa fa-database fa-lg fa-fw me-2 text-secondary" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="database" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M448 80v48c0 44.2-100.3 80-224 80S0 172.2 0 128V80C0 35.8 100.3 0 224 0S448 35.8 448 80zM393.2 214.7c20.8-7.4 39.9-16.9 54.8-28.6V288c0 44.2-100.3 80-224 80S0 332.2 0 288V186.1c14.9 11.8 34 21.2 54.8 28.6C99.7 230.7 159.5 240 224 240s124.3-9.3 169.2-25.3zM0 346.1c14.9 11.8 34 21.2 54.8 28.6C99.7 390.7 159.5 400 224 400s124.3-9.3 169.2-25.3c20.8-7.4 39.9-16.9 54.8-28.6V432c0 44.2-100.3 80-224 80S0 476.2 0 432V346.1z"></path></svg><!-- <i class="fas fa-database fa-lg fa-fw me-2 text-secondary"></i> Font Awesome fontawesome.com --> MySQL
								</button>
							</h2>
							<div id="collapse-mysql" class="accordion-collapse collapse" aria-labelledby="heading-mysql" style="">
								<div class="accordion-body">
									<p>You can administer your MySQL databases with <a href="/phpMyAdmin/?lang=en" class="btn btn-link px-0 py-0 align-baseline phpmyadmin-link" target="_blank">phpMyAdmin</a> or <a href="/adminer" class="btn btn-link px-0 py-0 align-baseline adminer-link" target="_blank">Adminer</a>.</p>
									<p>To connect to the MySQL server from your own scripts use the following connection parameters:</p>
									<table class="table table-hover">
										<tbody><tr>
											<th style="width:20%">Host</th>
											<td><code>localhost</code> / <code>127.0.0.1</code> (depending on language and/or connection method used)</td>
										</tr>
										<tr>
											<th>Port</th>
											<td><code>8889</code></td>
										</tr>
										<tr>
											<th>Username</th>
											<td><code>root</code></td>
										</tr>
										<tr>
											<th>Password</th>
											<td><code>root</code></td>
										</tr>
																				<tr>
											<th>Socket</th>
											<td><code>/Applications/MAMP/tmp/mysql/mysql.sock</code></td>
										</tr>
																			</tbody></table>
									<h3 class="text-secondary fw-light h5">Examples</h3>

									<ul class="nav nav-tabs nav-fill" id="mysql-examples" role="tablist">
										<li class="nav-item" role="presentation">
											<button class="nav-link text-secondary" id="mysql-example-1-tab" data-bs-toggle="tab" data-bs-target="#mysql-example-1" type="button" role="tab" aria-controls="mysql-example-1-tab" aria-selected="false" tabindex="-1">PHP</button>
										</li>
										<li class="nav-item" role="presentation">
											<button class="nav-link text-secondary active" id="mysql-example-2-tab" data-bs-toggle="tab" data-bs-target="#mysql-example-2" type="button" role="tab" aria-controls="mysql-example-2-tab" aria-selected="true">Python</button>
										</li>
									</ul>
									<div class="tab-content border border-top-0" id="mysql-examples-content">
										<div class="tab-pane" id="mysql-example-1" role="tabpanel" aria-labelledby="mysql-example-1-tab">
										<h4 class="text-secondary fw-light-4 px-3 pt-3 h5">Connect using an UNIX socket (preferred)</h4>
<pre class="language-php" tabindex="0"><code class="language-php"><span class="token php language-php"><span class="token delimiter important">&lt;?php</span>
  <span class="token variable">$db_host</span> <span class="token operator">=</span> <span class="token string single-quoted-string">'localhost'</span><span class="token punctuation">;</span>
  <span class="token variable">$db_user</span> <span class="token operator">=</span> <span class="token string single-quoted-string">'root'</span><span class="token punctuation">;</span>
  <span class="token variable">$db_password</span> <span class="token operator">=</span> <span class="token string single-quoted-string">'root'</span><span class="token punctuation">;</span>
  <span class="token variable">$db_db</span> <span class="token operator">=</span> <span class="token string single-quoted-string">'mydatabase'</span><span class="token punctuation">;</span>
 
  <span class="token variable">$mysqli</span> <span class="token operator">=</span> @<span class="token keyword">new</span> <span class="token class-name">mysqli</span><span class="token punctuation">(</span>
    <span class="token variable">$db_host</span><span class="token punctuation">,</span>
    <span class="token variable">$db_user</span><span class="token punctuation">,</span>
    <span class="token variable">$db_password</span><span class="token punctuation">,</span>
    <span class="token variable">$db_db</span>
  <span class="token punctuation">)</span><span class="token punctuation">;</span>
	
  <span class="token keyword">if</span> <span class="token punctuation">(</span><span class="token variable">$mysqli</span><span class="token operator">-&gt;</span><span class="token property">connect_error</span><span class="token punctuation">)</span> <span class="token punctuation">{</span>
    <span class="token keyword">echo</span> <span class="token string single-quoted-string">'Errno: '</span><span class="token operator">.</span><span class="token variable">$mysqli</span><span class="token operator">-&gt;</span><span class="token property">connect_errno</span><span class="token punctuation">;</span>
    <span class="token keyword">echo</span> <span class="token string single-quoted-string">'&lt;br&gt;'</span><span class="token punctuation">;</span>
    <span class="token keyword">echo</span> <span class="token string single-quoted-string">'Error: '</span><span class="token operator">.</span><span class="token variable">$mysqli</span><span class="token operator">-&gt;</span><span class="token property">connect_error</span><span class="token punctuation">;</span>
    <span class="token keyword">exit</span><span class="token punctuation">(</span><span class="token punctuation">)</span><span class="token punctuation">;</span>
  <span class="token punctuation">}</span>

  <span class="token keyword">echo</span> <span class="token string single-quoted-string">'Success: A proper connection to MySQL was made.'</span><span class="token punctuation">;</span>
  <span class="token keyword">echo</span> <span class="token string single-quoted-string">'&lt;br&gt;'</span><span class="token punctuation">;</span>
  <span class="token keyword">echo</span> <span class="token string single-quoted-string">'Host information: '</span><span class="token operator">.</span><span class="token variable">$mysqli</span><span class="token operator">-&gt;</span><span class="token property">host_info</span><span class="token punctuation">;</span>
  <span class="token keyword">echo</span> <span class="token string single-quoted-string">'&lt;br&gt;'</span><span class="token punctuation">;</span>
  <span class="token keyword">echo</span> <span class="token string single-quoted-string">'Protocol version: '</span><span class="token operator">.</span><span class="token variable">$mysqli</span><span class="token operator">-&gt;</span><span class="token property">protocol_version</span><span class="token punctuation">;</span>

  <span class="token variable">$mysqli</span><span class="token operator">-&gt;</span><span class="token function">close</span><span class="token punctuation">(</span><span class="token punctuation">)</span><span class="token punctuation">;</span>
<span class="token delimiter important">?&gt;</span></span></code></pre>
<h4 class="text-secondary fw-light px-3 pt-4 h5">Connect via network</h4>
<pre class="language-php" tabindex="0"><code class="language-php"><span class="token php language-php"><span class="token delimiter important">&lt;?php</span>
  <span class="token variable">$db_host</span> <span class="token operator">=</span> <span class="token string single-quoted-string">'127.0.0.1'</span><span class="token punctuation">;</span>
  <span class="token variable">$db_user</span> <span class="token operator">=</span> <span class="token string single-quoted-string">'root'</span><span class="token punctuation">;</span>
  <span class="token variable">$db_password</span> <span class="token operator">=</span> <span class="token string single-quoted-string">'root'</span><span class="token punctuation">;</span>
  <span class="token variable">$db_db</span> <span class="token operator">=</span> <span class="token string single-quoted-string">'mydatabase'</span><span class="token punctuation">;</span>
  <span class="token variable">$db_port</span> <span class="token operator">=</span> <span class="token number">8889</span><span class="token punctuation">;</span>

  <span class="token variable">$mysqli</span> <span class="token operator">=</span> <span class="token keyword">new</span> <span class="token class-name">mysqli</span><span class="token punctuation">(</span>
    <span class="token variable">$db_host</span><span class="token punctuation">,</span>
    <span class="token variable">$db_user</span><span class="token punctuation">,</span>
    <span class="token variable">$db_password</span><span class="token punctuation">,</span>
    <span class="token variable">$db_db</span><span class="token punctuation">,</span>
	<span class="token variable">$db_port</span>
  <span class="token punctuation">)</span><span class="token punctuation">;</span>
	
  <span class="token keyword">if</span> <span class="token punctuation">(</span><span class="token variable">$mysqli</span><span class="token operator">-&gt;</span><span class="token property">connect_error</span><span class="token punctuation">)</span> <span class="token punctuation">{</span>
    <span class="token keyword">echo</span> <span class="token string single-quoted-string">'Errno: '</span><span class="token operator">.</span><span class="token variable">$mysqli</span><span class="token operator">-&gt;</span><span class="token property">connect_errno</span><span class="token punctuation">;</span>
    <span class="token keyword">echo</span> <span class="token string single-quoted-string">'&lt;br&gt;'</span><span class="token punctuation">;</span>
    <span class="token keyword">echo</span> <span class="token string single-quoted-string">'Error: '</span><span class="token operator">.</span><span class="token variable">$mysqli</span><span class="token operator">-&gt;</span><span class="token property">connect_error</span><span class="token punctuation">;</span>
    <span class="token keyword">exit</span><span class="token punctuation">(</span><span class="token punctuation">)</span><span class="token punctuation">;</span>
  <span class="token punctuation">}</span>

  <span class="token keyword">echo</span> <span class="token string single-quoted-string">'Success: A proper connection to MySQL was made.'</span><span class="token punctuation">;</span>
  <span class="token keyword">echo</span> <span class="token string single-quoted-string">'&lt;br&gt;'</span><span class="token punctuation">;</span>
  <span class="token keyword">echo</span> <span class="token string single-quoted-string">'Host information: '</span><span class="token operator">.</span><span class="token variable">$mysqli</span><span class="token operator">-&gt;</span><span class="token property">host_info</span><span class="token punctuation">;</span>
  <span class="token keyword">echo</span> <span class="token string single-quoted-string">'&lt;br&gt;'</span><span class="token punctuation">;</span>
  <span class="token keyword">echo</span> <span class="token string single-quoted-string">'Protocol version: '</span><span class="token operator">.</span><span class="token variable">$mysqli</span><span class="token operator">-&gt;</span><span class="token property">protocol_version</span><span class="token punctuation">;</span>

  <span class="token variable">$mysqli</span><span class="token operator">-&gt;</span><span class="token function">close</span><span class="token punctuation">(</span><span class="token punctuation">)</span><span class="token punctuation">;</span>
<span class="token delimiter important">?&gt;</span></span></code></pre>
										</div>
										<div class="tab-pane active show" id="mysql-example-2" role="tabpanel" aria-labelledby="mysql-example-2-tab">
<h4 class="text-secondary fw-light px-3 pt-3 h5">Connect using an UNIX socket (preferred)</h4>
<pre class="language-python" tabindex="0"><code class="language-python"><span class="token comment">#!/usr/bin/env /Applications/MAMP/Library/bin/python</span>

<span class="token keyword">import</span> mysql<span class="token punctuation">.</span>connector

config <span class="token operator">=</span> <span class="token punctuation">{</span>
  <span class="token string">'user'</span><span class="token punctuation">:</span> <span class="token string">'root'</span><span class="token punctuation">,</span>
  <span class="token string">'password'</span><span class="token punctuation">:</span> <span class="token string">'root'</span><span class="token punctuation">,</span>
  <span class="token string">'host'</span><span class="token punctuation">:</span> <span class="token string">'localhost'</span><span class="token punctuation">,</span>
  <span class="token string">'unix_socket'</span><span class="token punctuation">:</span> <span class="token string">'/Applications/MAMP/tmp/mysql/mysql.sock'</span><span class="token punctuation">,</span>
  <span class="token string">'database'</span><span class="token punctuation">:</span> <span class="token string">'mydatabase'</span><span class="token punctuation">,</span>
  <span class="token string">'raise_on_warnings'</span><span class="token punctuation">:</span> <span class="token boolean">True</span>
<span class="token punctuation">}</span>

cnx <span class="token operator">=</span> mysql<span class="token punctuation">.</span>connector<span class="token punctuation">.</span>connect<span class="token punctuation">(</span><span class="token operator">**</span>config<span class="token punctuation">)</span>

cursor <span class="token operator">=</span> cnx<span class="token punctuation">.</span>cursor<span class="token punctuation">(</span>dictionary<span class="token operator">=</span><span class="token boolean">True</span><span class="token punctuation">)</span>

cursor<span class="token punctuation">.</span>execute<span class="token punctuation">(</span><span class="token string">'SELECT `id`, `name` FROM `test`'</span><span class="token punctuation">)</span>

results <span class="token operator">=</span> cursor<span class="token punctuation">.</span>fetchall<span class="token punctuation">(</span><span class="token punctuation">)</span>

<span class="token keyword">for</span> row <span class="token keyword">in</span> results<span class="token punctuation">:</span>
  <span class="token builtin">id</span> <span class="token operator">=</span> row<span class="token punctuation">[</span><span class="token string">'id'</span><span class="token punctuation">]</span>
  title <span class="token operator">=</span> row<span class="token punctuation">[</span><span class="token string">'name'</span><span class="token punctuation">]</span>
  <span class="token keyword">print</span> <span class="token string">'%s | %s'</span> <span class="token operator">%</span> <span class="token punctuation">(</span><span class="token builtin">id</span><span class="token punctuation">,</span> title<span class="token punctuation">)</span>

cnx<span class="token punctuation">.</span>close<span class="token punctuation">(</span><span class="token punctuation">)</span>
</code></pre>
<h4 class="text-secondary fw-light px-3 pt-4 h5">Connect via network</h4>
<pre class="language-python" tabindex="0"><code class="language-python"><span class="token comment">#!/usr/bin/env /Applications/MAMP/Library/bin/python</span>

<span class="token keyword">import</span> mysql<span class="token punctuation">.</span>connector

config <span class="token operator">=</span> <span class="token punctuation">{</span>
  <span class="token string">'user'</span><span class="token punctuation">:</span> <span class="token string">'root'</span><span class="token punctuation">,</span>
  <span class="token string">'password'</span><span class="token punctuation">:</span> <span class="token string">'root'</span><span class="token punctuation">,</span>
  <span class="token string">'host'</span><span class="token punctuation">:</span> <span class="token string">'127.0.0.1'</span><span class="token punctuation">,</span>
  <span class="token string">'port'</span><span class="token punctuation">:</span> <span class="token number">8889</span><span class="token punctuation">,</span>
  <span class="token string">'database'</span><span class="token punctuation">:</span> <span class="token string">'mydatabase'</span><span class="token punctuation">,</span>
  <span class="token string">'raise_on_warnings'</span><span class="token punctuation">:</span> <span class="token boolean">True</span>
<span class="token punctuation">}</span>

cnx <span class="token operator">=</span> mysql<span class="token punctuation">.</span>connector<span class="token punctuation">.</span>connect<span class="token punctuation">(</span><span class="token operator">**</span>config<span class="token punctuation">)</span>

cursor <span class="token operator">=</span> cnx<span class="token punctuation">.</span>cursor<span class="token punctuation">(</span>dictionary<span class="token operator">=</span><span class="token boolean">True</span><span class="token punctuation">)</span>

cursor<span class="token punctuation">.</span>execute<span class="token punctuation">(</span><span class="token string">'SELECT `id`, `name` FROM `test`'</span><span class="token punctuation">)</span>

results <span class="token operator">=</span> cursor<span class="token punctuation">.</span>fetchall<span class="token punctuation">(</span><span class="token punctuation">)</span>

<span class="token keyword">for</span> row <span class="token keyword">in</span> results<span class="token punctuation">:</span>
  <span class="token builtin">id</span> <span class="token operator">=</span> row<span class="token punctuation">[</span><span class="token string">'id'</span><span class="token punctuation">]</span>
  title <span class="token operator">=</span> row<span class="token punctuation">[</span><span class="token string">'name'</span><span class="token punctuation">]</span>
  <span class="token keyword">print</span> <span class="token string">'%s | %s'</span> <span class="token operator">%</span> <span class="token punctuation">(</span><span class="token builtin">id</span><span class="token punctuation">,</span> title<span class="token punctuation">)</span>

cnx<span class="token punctuation">.</span>close<span class="token punctuation">(</span><span class="token punctuation">)</span>
</code></pre>
										</div>
									</div>

								</div>
							</div>
						</div>

						
						<div class="accordion-item">
							<h2 class="accordion-header" id="heading-sqlite">
								<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-sqlite" aria-expanded="true" aria-controls="collapse-sqlite">
								 <svg class="svg-inline--fa fa-database fa-lg fa-fw me-2 text-secondary" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="database" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M448 80v48c0 44.2-100.3 80-224 80S0 172.2 0 128V80C0 35.8 100.3 0 224 0S448 35.8 448 80zM393.2 214.7c20.8-7.4 39.9-16.9 54.8-28.6V288c0 44.2-100.3 80-224 80S0 332.2 0 288V186.1c14.9 11.8 34 21.2 54.8 28.6C99.7 230.7 159.5 240 224 240s124.3-9.3 169.2-25.3zM0 346.1c14.9 11.8 34 21.2 54.8 28.6C99.7 390.7 159.5 400 224 400s124.3-9.3 169.2-25.3c20.8-7.4 39.9-16.9 54.8-28.6V432c0 44.2-100.3 80-224 80S0 476.2 0 432V346.1z"></path></svg><!-- <i class="fas fa-database fa-lg fa-fw me-2 text-secondary"></i> Font Awesome fontawesome.com --> SQLite
								</button>
							</h2>
							<div id="collapse-sqlite" class="accordion-collapse collapse show" aria-labelledby="heading-sqlite" style="">
								<div class="accordion-body">
									<p>Manage your SQLite databases with <a href="/phpLiteAdmin/" target="_blank">phpLiteAdmin</a>.</p>
									<h3 class="text-secondary fw-light h5">Examples</h3>

									<ul class="nav nav-tabs nav-fill" id="sqlite-examples" role="tablist">
										<li class="nav-item" role="presentation">
											<button class="nav-link text-secondary active" id="sqlite-example-1-tab" data-bs-toggle="tab" data-bs-target="#sqlite-example-1" type="button" role="tab" aria-controls="sqlite-example-1-tab" aria-selected="true">PHP<br><small>Stored in a disk file</small></button>
										</li>
										<li class="nav-item" role="presentation">
											<button class="nav-link text-secondary" id="sqlite-example-2-tab" data-bs-toggle="tab" data-bs-target="#sqlite-example-2" type="button" role="tab" aria-controls="sqlite-example-2-tab" aria-selected="false" tabindex="-1">PHP<br><small>Stored in memory</small></button>
										</li>
									</ul>
									<div class="tab-content border border-top-0" id="sqlite-examples-content">
									  <div class="tab-pane show active" id="sqlite-example-1" role="tabpanel" aria-labelledby="sqlite-example-1-tab">
<pre class="language-php" tabindex="0"><code class="language-php"><span class="token php language-php"><span class="token delimiter important">&lt;?php</span>
  <span class="token variable">$db</span> <span class="token operator">=</span> <span class="token keyword">new</span> <span class="token class-name">SQLite3</span><span class="token punctuation">(</span><span class="token string single-quoted-string">'/Applications/MAMP/db/sqlite/mydatabase.db'</span><span class="token punctuation">)</span><span class="token punctuation">;</span>
  <span class="token variable">$db</span><span class="token operator">-&gt;</span><span class="token function">exec</span><span class="token punctuation">(</span><span class="token string double-quoted-string">"CREATE TABLE items(id INTEGER PRIMARY KEY, name TEXT)"</span><span class="token punctuation">)</span><span class="token punctuation">;</span>
  <span class="token variable">$db</span><span class="token operator">-&gt;</span><span class="token function">exec</span><span class="token punctuation">(</span><span class="token string double-quoted-string">"INSERT INTO items(name) VALUES('Name 1')"</span><span class="token punctuation">)</span><span class="token punctuation">;</span>
  <span class="token variable">$db</span><span class="token operator">-&gt;</span><span class="token function">exec</span><span class="token punctuation">(</span><span class="token string double-quoted-string">"INSERT INTO items(name) VALUES('Name 2')"</span><span class="token punctuation">)</span><span class="token punctuation">;</span>

  <span class="token variable">$last_row_id</span> <span class="token operator">=</span> <span class="token variable">$db</span><span class="token operator">-&gt;</span><span class="token function">lastInsertRowID</span><span class="token punctuation">(</span><span class="token punctuation">)</span><span class="token punctuation">;</span>

  <span class="token keyword">echo</span> <span class="token string single-quoted-string">'The last inserted row ID is '</span><span class="token operator">.</span><span class="token variable">$last_row_id</span><span class="token operator">.</span><span class="token string single-quoted-string">'.'</span><span class="token punctuation">;</span>

  <span class="token variable">$result</span> <span class="token operator">=</span> <span class="token variable">$db</span><span class="token operator">-&gt;</span><span class="token function">query</span><span class="token punctuation">(</span><span class="token string single-quoted-string">'SELECT * FROM items'</span><span class="token punctuation">)</span><span class="token punctuation">;</span>

  <span class="token keyword">while</span> <span class="token punctuation">(</span><span class="token variable">$row</span> <span class="token operator">=</span> <span class="token variable">$result</span><span class="token operator">-&gt;</span><span class="token function">fetchArray</span><span class="token punctuation">(</span><span class="token punctuation">)</span><span class="token punctuation">)</span> <span class="token punctuation">{</span>
    <span class="token keyword">echo</span> <span class="token string single-quoted-string">'&lt;br&gt;'</span><span class="token punctuation">;</span>
    <span class="token keyword">echo</span> <span class="token string single-quoted-string">'id: '</span><span class="token operator">.</span><span class="token variable">$row</span><span class="token punctuation">[</span><span class="token string single-quoted-string">'id'</span><span class="token punctuation">]</span><span class="token operator">.</span><span class="token string single-quoted-string">' / name: '</span><span class="token operator">.</span><span class="token variable">$row</span><span class="token punctuation">[</span><span class="token string single-quoted-string">'name'</span><span class="token punctuation">]</span><span class="token punctuation">;</span>
  <span class="token punctuation">}</span>

  <span class="token variable">$db</span><span class="token operator">-&gt;</span><span class="token function">exec</span><span class="token punctuation">(</span><span class="token string single-quoted-string">'DELETE FROM items'</span><span class="token punctuation">)</span><span class="token punctuation">;</span>

  <span class="token variable">$changes</span> <span class="token operator">=</span> <span class="token variable">$db</span><span class="token operator">-&gt;</span><span class="token function">changes</span><span class="token punctuation">(</span><span class="token punctuation">)</span><span class="token punctuation">;</span>

  <span class="token keyword">echo</span> <span class="token string single-quoted-string">'&lt;br&gt;'</span><span class="token punctuation">;</span>
  <span class="token keyword">echo</span> <span class="token string single-quoted-string">'The DELETE statement removed '</span><span class="token operator">.</span><span class="token variable">$changes</span><span class="token operator">.</span><span class="token string single-quoted-string">' rows.'</span><span class="token punctuation">;</span>
<span class="token delimiter important">?&gt;</span></span></code></pre>
									  </div>
									  <div class="tab-pane" id="sqlite-example-2" role="tabpanel" aria-labelledby="sqlite-example-2-tab">
<pre class="language-php" tabindex="0"><code class="language-php"><span class="token php language-php"><span class="token delimiter important">&lt;?php</span>
  <span class="token variable">$db</span> <span class="token operator">=</span> <span class="token keyword">new</span> <span class="token class-name">SQLite3</span><span class="token punctuation">(</span><span class="token string single-quoted-string">':memory:'</span><span class="token punctuation">)</span><span class="token punctuation">;</span>
  <span class="token variable">$db</span><span class="token operator">-&gt;</span><span class="token function">exec</span><span class="token punctuation">(</span><span class="token string double-quoted-string">"CREATE TABLE items(id INTEGER PRIMARY KEY, name TEXT)"</span><span class="token punctuation">)</span><span class="token punctuation">;</span>
  <span class="token variable">$db</span><span class="token operator">-&gt;</span><span class="token function">exec</span><span class="token punctuation">(</span><span class="token string double-quoted-string">"INSERT INTO items(name) VALUES('Name 1')"</span><span class="token punctuation">)</span><span class="token punctuation">;</span>
  <span class="token variable">$db</span><span class="token operator">-&gt;</span><span class="token function">exec</span><span class="token punctuation">(</span><span class="token string double-quoted-string">"INSERT INTO items(name) VALUES('Name 2')"</span><span class="token punctuation">)</span><span class="token punctuation">;</span>

  <span class="token variable">$last_row_id</span> <span class="token operator">=</span> <span class="token variable">$db</span><span class="token operator">-&gt;</span><span class="token function">lastInsertRowID</span><span class="token punctuation">(</span><span class="token punctuation">)</span><span class="token punctuation">;</span>

  <span class="token keyword">echo</span> <span class="token string single-quoted-string">'The last inserted row ID is '</span><span class="token operator">.</span><span class="token variable">$last_row_id</span><span class="token operator">.</span><span class="token string single-quoted-string">'.'</span><span class="token punctuation">;</span>

  <span class="token variable">$result</span> <span class="token operator">=</span> <span class="token variable">$db</span><span class="token operator">-&gt;</span><span class="token function">query</span><span class="token punctuation">(</span><span class="token string single-quoted-string">'SELECT * FROM items'</span><span class="token punctuation">)</span><span class="token punctuation">;</span>

  <span class="token keyword">while</span> <span class="token punctuation">(</span><span class="token variable">$row</span> <span class="token operator">=</span> <span class="token variable">$result</span><span class="token operator">-&gt;</span><span class="token function">fetchArray</span><span class="token punctuation">(</span><span class="token punctuation">)</span><span class="token punctuation">)</span> <span class="token punctuation">{</span>
    <span class="token keyword">echo</span> <span class="token string single-quoted-string">'&lt;br&gt;'</span><span class="token punctuation">;</span>
    <span class="token keyword">echo</span> <span class="token string single-quoted-string">'id: '</span><span class="token operator">.</span><span class="token variable">$row</span><span class="token punctuation">[</span><span class="token string single-quoted-string">'id'</span><span class="token punctuation">]</span><span class="token operator">.</span><span class="token string single-quoted-string">' / name: '</span><span class="token operator">.</span><span class="token variable">$row</span><span class="token punctuation">[</span><span class="token string single-quoted-string">'name'</span><span class="token punctuation">]</span><span class="token punctuation">;</span>
  <span class="token punctuation">}</span>

  <span class="token variable">$db</span><span class="token operator">-&gt;</span><span class="token function">exec</span><span class="token punctuation">(</span><span class="token string single-quoted-string">'DELETE FROM items'</span><span class="token punctuation">)</span><span class="token punctuation">;</span>

  <span class="token variable">$changes</span> <span class="token operator">=</span> <span class="token variable">$db</span><span class="token operator">-&gt;</span><span class="token function">changes</span><span class="token punctuation">(</span><span class="token punctuation">)</span><span class="token punctuation">;</span>

  <span class="token keyword">echo</span> <span class="token string single-quoted-string">'&lt;br&gt;'</span><span class="token punctuation">;</span>
  <span class="token keyword">echo</span> <span class="token string single-quoted-string">'The DELETE statement removed '</span><span class="token operator">.</span><span class="token variable">$changes</span><span class="token operator">.</span><span class="token string single-quoted-string">' rows.'</span><span class="token punctuation">;</span>
<span class="token delimiter important">?&gt;</span></span></code></pre>
									  </div>
								  </div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>