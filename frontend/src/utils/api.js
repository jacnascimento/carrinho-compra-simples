/**
 * Retry logic com exponential backoff para requisições HTTP
 */

/**
 * Aguarda um tempo determinado (delay)
 */
const delay = (ms) => new Promise(resolve => setTimeout(resolve, ms))

/**
 * Verifica se um erro é retryable (pode tentar novamente)
 */
const isRetryableError = (error, response) => {
    // Erros de rede (sem resposta)
    if (!response) {
        return true
    }

    // Erros 429 (Too Many Requests) - rate limiting
    if (response.status === 429) {
        return true
    }

    // Erros 500, 502, 503, 504 - erros de servidor
    if (response.status >= 500 && response.status < 600) {
        return true
    }

    // Erros 408 - Request Timeout
    if (response.status === 408) {
        return true
    }

    // Outros erros não são retryable
    return false
}

/**
 * Faz uma requisição HTTP com retry automático
 * 
 * @param {string} url - URL da requisição
 * @param {RequestInit} options - Opções do fetch
 * @param {Object} retryConfig - Configurações de retry
 * @param {number} retryConfig.maxRetries - Número máximo de tentativas (padrão: 3)
 * @param {number} retryConfig.initialDelay - Delay inicial em ms (padrão: 1000)
 * @param {number} retryConfig.maxDelay - Delay máximo em ms (padrão: 10000)
 * @param {number} retryConfig.backoffMultiplier - Multiplicador do backoff (padrão: 2)
 * @returns {Promise<Response>}
 */
export async function fetchWithRetry(url, options = {}, retryConfig = {}) {
    const {
        maxRetries = 3,
        initialDelay = 1000,
        maxDelay = 10000,
        backoffMultiplier = 2
    } = retryConfig

    let lastError = null
    let lastResponse = null

    for (let attempt = 0; attempt <= maxRetries; attempt++) {
        try {
            const response = await fetch(url, options)

            // Se a resposta foi bem-sucedida, retornar
            if (response.ok) {
                return response
            }

            // Verificar se é um erro retryable
            if (isRetryableError(null, response)) {
                lastResponse = response

                // Se não é a última tentativa, aguardar e tentar novamente
                if (attempt < maxRetries) {
                    // Calcular delay com exponential backoff
                    const delayMs = Math.min(
                        initialDelay * Math.pow(backoffMultiplier, attempt),
                        maxDelay
                    )

                    // Se for 429 (rate limit), usar o Retry-After header se disponível
                    const retryAfter = response.headers.get('Retry-After')
                    const waitTime = retryAfter
                        ? parseInt(retryAfter) * 1000
                        : delayMs

                    await delay(waitTime)
                    continue
                }
            }

            // Se não é retryable ou acabaram as tentativas, retornar a resposta
            return response

        } catch (error) {
            lastError = error

            // Verificar se é um erro de rede retryable
            if (isRetryableError(error, null) && attempt < maxRetries) {
                // Calcular delay com exponential backoff
                const delayMs = Math.min(
                    initialDelay * Math.pow(backoffMultiplier, attempt),
                    maxDelay
                )

                await delay(delayMs)
                continue
            }

            // Se não é retryable ou acabaram as tentativas, lançar o erro
            throw error
        }
    }

    // Se chegou aqui, todas as tentativas falharam
    if (lastError) {
        throw lastError
    }

    // Se não há erro mas a resposta falhou, retornar a última resposta
    return lastResponse
}

/**
 * Faz uma requisição POST JSON com retry
 */
export async function postWithRetry(url, data, options = {}, retryConfig = {}) {
    const defaultOptions = {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            ...options.headers
        },
        body: JSON.stringify(data),
        ...options
    }

    return fetchWithRetry(url, defaultOptions, retryConfig)
}

/**
 * Faz uma requisição GET com retry
 */
export async function getWithRetry(url, options = {}, retryConfig = {}) {
    const defaultOptions = {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            ...options.headers
        },
        ...options
    }

    return fetchWithRetry(url, defaultOptions, retryConfig)
}

