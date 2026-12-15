    </main>
    
    <footer class="footer">
        <div class="container">
            <p>Sistema de Gestión de Gimnasio - Arquitectura Cliente-Servidor con MVC</p>
            <p><small>CLIENTE: Navegador Web | SERVIDOR: PHP + PostgreSQL</small></p>
            <?php
            // Evidencia Cliente-Servidor: IPs de los dos nodos que participan en esta petición
            // Apache define SERVER_ADDR; el servidor embebido de PHP (php -S) solo define SERVER_NAME
            $ipServidor = $_SERVER['SERVER_ADDR'] ?? ($_SERVER['SERVER_NAME'] ?? '');
            if ($ipServidor === '' || $ipServidor === '0.0.0.0' || $ipServidor === '::') {
                $ipServidor = parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST)
                    ?: gethostbyname((string) gethostname());
            }
            $nodoServidor = $ipServidor . ' (' . gethostname() . ')';
            $nodoCliente = $_SERVER['REMOTE_ADDR'] ?? 'desconocida';
            $navegador = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '';
            ?>
            <p class="node-info">
                <small>
                    🖥️ Nodo SERVIDOR: <strong><?php echo htmlspecialchars($nodoServidor); ?></strong>
                    &nbsp;|&nbsp;
                    💻 Petición recibida desde (nodo CLIENTE): <strong><?php echo htmlspecialchars($nodoCliente); ?></strong>
                    <?php if ($navegador !== '') : ?>
                        &nbsp;|&nbsp; Navegador de origen: <?php echo htmlspecialchars($navegador); ?>
                    <?php endif; ?>
                </small>
            </p>
        </div>
    </footer>
    
    <script src="/assets/js/main.js"></script>
</body>
</html>




