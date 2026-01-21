import { useState, useEffect } from 'react'
import Input from '../common/Input'
import Button from '../common/Button'
import Alert from '../common/Alert'
import api from '../../services/api'
import { handleApiError } from '../../utils/errorHandler'
import { validatePositiveNumber } from '../../utils/validation'
import { formatCurrency } from '../../utils/validation'
import './PriceManagement.css'

function PriceManagement({ fuels, onUpdate }) {
  const [prices, setPrices] = useState({})
  const [loading, setLoading] = useState(false)
  const [error, setError] = useState(null)
  const [success, setSuccess] = useState(null)

  useEffect(() => {
    const initialPrices = {}
    fuels.forEach(fuel => {
      initialPrices[fuel.id] = fuel.current_price || ''
    })
    setPrices(initialPrices)
  }, [fuels])

  const handlePriceChange = (fuelId, value) => {
    setPrices(prev => ({ ...prev, [fuelId]: value }))
  }

  const handleUpdatePrice = async (fuelId) => {
    const price = prices[fuelId]
    
    if (!validatePositiveNumber(price)) {
      setError('Preço deve ser um número positivo')
      return
    }

    try {
      setLoading(true)
      await api.post(`/fuels/${fuelId}/prices`, {
        price_per_liter: parseFloat(price),
        effective_date: new Date().toISOString()
      })
      setSuccess(`Preço do ${fuels.find(f => f.id === fuelId)?.name} atualizado com sucesso!`)
      onUpdate()
      setTimeout(() => setSuccess(null), 3000)
    } catch (err) {
      setError(handleApiError(err))
    } finally {
      setLoading(false)
    }
  }

  const handleUpdateAll = async () => {
    try {
      setLoading(true)
      const updates = Object.entries(prices)
        .filter(([_, price]) => validatePositiveNumber(price))
        .map(([fuelId, price]) => ({
          fuel_id: parseInt(fuelId),
          price: parseFloat(price),
          effective_date: new Date().toISOString()
        }))

      await Promise.all(
        updates.map(update =>
          api.post(`/fuels/${update.fuel_id}/prices`, {
            price: update.price,
            effective_date: update.effective_date
          })
        )
      )

      setSuccess('Todos os preços foram atualizados com sucesso!')
      onUpdate()
      setTimeout(() => setSuccess(null), 3000)
    } catch (err) {
      setError(handleApiError(err))
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className="price-management">
      {error && <Alert type="danger" message={error} onClose={() => setError(null)} />}
      {success && <Alert type="success" message={success} onClose={() => setSuccess(null)} />}

      <div className="price-list">
        {fuels.map(fuel => (
          <div key={fuel.id} className="price-item">
            <div className="price-info">
              <h4>{fuel.name}</h4>
              <span className="current-price">
                Preço atual: {formatCurrency(fuel.current_price || 0)}
              </span>
            </div>
            <div className="price-input-group">
              <Input
                label="Novo Preço (KZ)"
                type="number"
                step="0.01"
                value={prices[fuel.id] || ''}
                onChange={(e) => handlePriceChange(fuel.id, e.target.value)}
                placeholder="0.00"
              />
              <Button
                variant="primary"
                onClick={() => handleUpdatePrice(fuel.id)}
                disabled={loading || !prices[fuel.id]}
              >
                Atualizar
              </Button>
            </div>
          </div>
        ))}
      </div>

      <div className="price-actions">
        <Button variant="success" onClick={handleUpdateAll} disabled={loading}>
          Atualizar Todos os Preços
        </Button>
      </div>
    </div>
  )
}

export default PriceManagement

