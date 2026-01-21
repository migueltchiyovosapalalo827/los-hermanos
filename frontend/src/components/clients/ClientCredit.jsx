import { useState, useEffect } from 'react'
import Input from '../common/Input'
import Button from '../common/Button'
import Alert from '../common/Alert'
import api from '../../services/api'
import { handleApiError } from '../../utils/errorHandler'
import { validatePositiveNumber } from '../../utils/validation'
import { formatCurrency } from '../../utils/validation'

function ClientCredit({ client, onUpdate }) {
  const [creditData, setCreditData] = useState(null)
  const [formData, setFormData] = useState({
    credit_limit: '',
    payment_amount: ''
  })
  const [errors, setErrors] = useState({})
  const [loading, setLoading] = useState(false)

  useEffect(() => {
    loadCreditData()
  }, [client.id])

  const loadCreditData = async () => {
    try {
      const response = await api.get(`/customers/${client.id}/credit`)
      setCreditData(response.data.data)
      setFormData({
        credit_limit: response.data.data.credit_limit || '',
        payment_amount: ''
      })
    } catch (error) {
      console.error('Erro ao carregar dados de crédito:', error)
    }
  }

  const handleUpdateLimit = async (e) => {
    e.preventDefault()
    
    if (!validatePositiveNumber(formData.credit_limit)) {
      setErrors({ credit_limit: 'Limite deve ser um número positivo' })
      return
    }

    try {
      setLoading(true)
      await api.put(`/clients/${client.id}/credit`, {
        credit_limit: parseFloat(formData.credit_limit)
      })
      await loadCreditData()
      setErrors({})
    } catch (error) {
      const errorMessage = handleApiError(error)
      setErrors({ submit: errorMessage })
    } finally {
      setLoading(false)
    }
  }

  const handlePayment = async (e) => {
    e.preventDefault()
    
    if (!validatePositiveNumber(formData.payment_amount)) {
      setErrors({ payment_amount: 'Valor deve ser um número positivo' })
      return
    }

    try {
      setLoading(true)
      await api.post(`/customers/${client.id}/credit/payment`, {
        amount: parseFloat(formData.payment_amount)
      })
      await loadCreditData()
      setFormData(prev => ({ ...prev, payment_amount: '' }))
      setErrors({})
      onUpdate()
    } catch (error) {
      const errorMessage = handleApiError(error)
      setErrors({ submit: errorMessage })
    } finally {
      setLoading(false)
    }
  }

  if (!creditData) {
    return <div>Carregando...</div>
  }

  return (
    <div style={{ padding: '1rem 0' }}>
      <div style={{ marginBottom: '1.5rem', padding: '1rem', background: '#f9f9f9', borderRadius: '8px' }}>
        <h4>{client.name}</h4>
        <div style={{ marginTop: '1rem' }}>
          <p>Limite de Crédito: {formatCurrency(creditData.credit_limit || 0)}</p>
          <p>Crédito Utilizado: {formatCurrency(creditData.used_credit || 0)}</p>
          <p>Crédito Disponível: {formatCurrency((creditData.credit_limit || 0) - (creditData.used_credit || 0))}</p>
        </div>
      </div>

      <form onSubmit={handleUpdateLimit} style={{ marginBottom: '2rem' }}>
        <h5>Atualizar Limite de Crédito</h5>
        <Input
          label="Novo Limite (KZ)"
          name="credit_limit"
          type="number"
          step="0.01"
          value={formData.credit_limit}
          onChange={(e) => setFormData(prev => ({ ...prev, credit_limit: e.target.value }))}
          error={errors.credit_limit}
        />
        <Button type="submit" variant="primary" disabled={loading}>
          Atualizar Limite
        </Button>
      </form>

      <form onSubmit={handlePayment}>
        <h5>Registrar Pagamento</h5>
        <Input
          label="Valor do Pagamento (KZ)"
          name="payment_amount"
          type="number"
          step="0.01"
          value={formData.payment_amount}
          onChange={(e) => setFormData(prev => ({ ...prev, payment_amount: e.target.value }))}
          error={errors.payment_amount}
        />
        <Button type="submit" variant="success" disabled={loading}>
          Registrar Pagamento
        </Button>
      </form>

      {errors.submit && (
        <Alert type="danger" message={errors.submit} />
      )}
    </div>
  )
}

export default ClientCredit

