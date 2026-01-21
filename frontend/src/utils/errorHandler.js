export const handleApiError = (error) => {
  if (error.response) {
    // Erro da API
    const { status, data } = error.response
    
    switch (status) {
      case 400:
        return data.message || 'Dados inválidos. Verifique os campos e tente novamente.'
      case 401:
        return 'Sessão expirada. Por favor, faça login novamente.'
      case 403:
        return 'Você não tem permissão para realizar esta ação.'
      case 404:
        return 'Recurso não encontrado.'
      case 422:
        return data.message || 'Erro de validação. Verifique os dados informados.'
      case 500:
        return 'Erro interno do servidor. Tente novamente mais tarde.'
      default:
        return data.message || 'Ocorreu um erro. Tente novamente.'
    }
  } else if (error.request) {
    // Erro de rede
    return 'Erro de conexão. Verifique sua internet e tente novamente.'
  } else {
    // Outro erro
    return error.message || 'Ocorreu um erro inesperado.'
  }
}

export const showError = (error, setError) => {
  const message = handleApiError(error)
  setError(message)
  setTimeout(() => setError(null), 5000)
}

