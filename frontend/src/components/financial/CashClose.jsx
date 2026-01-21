import { useState, useEffect } from 'react'
import Input from '../common/Input'
import Button from '../common/Button'
import Alert from '../common/Alert'
import api from '../../services/api'
import { handleApiError } from '../../utils/errorHandler'
import { formatCurrency } from '../../utils/validation'
import './CashClose.css'

function CashClose({ onSuccess, onCancel }) {
  const [formData, setFormData] = useState({
    final_amount: '',
    notes: ''
  })
  const [cashData, setCashData] = useState(null)
  const [errors, setErrors] = useState({})
  const [loading, setLoading] = useState(false)

  useEffect(() => {
    loadCashData()
  }, [])

  const loadCashData = async () => {
    try {
      const response = await api.get('/cash-registers/current')
      setCashData(response.data.data)
    } catch (error) {
      console.error('Erro ao carregar dados do caixa:', error)
    }
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    
    if (!cashData || !cashData.id) {
      setErrors({ submit: 'Nenhum caixa aberto encontrado' })
      return
    }

    try {
      setLoading(true)
      await api.post(`/cash-registers/${cashData.id}/close`, {
        closing_amount: parseFloat(formData.final_amount),
        notes: formData.notes
      })
      onSuccess()
    } catch (error) {
      const errorMessage = handleApiError(error)
      setErrors({ submit: errorMessage })
    } finally {
      setLoading(false)
    }
  }

  const handleChange = (e) => {
    const { name, value } = e.target
    setFormData(prev => ({ ...prev, [name]: value }))
  }

  const difference = cashData && formData.final_amount
    ? parseFloat(formData.final_amount) - (cashData.expected_amount || 0)
    : 0

  return (
    <form onSubmit={handleSubmit}>
      {cashData && (
        <div className="cash-summary">
          <div className="summary-item">
            <label>Valor Inicial:</label>
            <span>{formatCurrency(cashData.initial_amount || 0)}</span>
          </div>
          <div className="summary-item">
            <label>Vendas do Dia:</label>
            <span>{formatCurrency(cashData.sales_amount || 0)}</span>
          </div>
          <div className="summary-item">
            <label>Valor Esperado:</label>
            <span>{formatCurrency(cashData.expected_amount || 0)}</span>
          </div>
        </div>
      )}

      <Input
        label="Valor Final (KZ)"
        name="final_amount"
        type="number"
        step="0.01"
        value={formData.final_amount}
        onChange={handleChange}
        error={errors.final_amount}
        required
      />

      {formData.final_amount && (
        <div className={`difference ${difference >= 0 ? 'positive' : 'negative'}`}>
          Diferença: {formatCurrency(Math.abs(difference))} {difference >= 0 ? '(Sobra)' : '(Falta)'}
        </div>
      )}

      <Input
        label="Observações"
        name="notes"
        value={formData.notes}
        onChange={handleChange}
        error={errors.notes}
      />

      {errors.submit && (
        <Alert type="danger" message={errors.submit} />
      )}

      <div style={{ display: 'flex', gap: '1rem', justifyContent: 'flex-end', marginTop: '1.5rem' }}>
        <Button type="button" variant="secondary" onClick={onCancel}>
          Cancelar
        </Button>
        <Button type="submit" variant="primary" disabled={loading}>
          {loading ? 'Fechando...' : 'Fechar Caixa'}
        </Button>
      </div>
    </form>
  )
}

export default CashClose

