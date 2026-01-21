import { useState, useEffect } from 'react'
import Alert from '../common/Alert'
import Modal from '../common/Modal'
import Button from '../common/Button'
import AddStockForm from './AddStockForm'
import { formatCurrency } from '../../utils/validation'
import './StockDashboard.css'

function StockDashboard({ fuels, onStockUpdate }) {
  const [alerts, setAlerts] = useState([])
  const [showAddStockModal, setShowAddStockModal] = useState(false)
  const [selectedFuel, setSelectedFuel] = useState(null)

  useEffect(() => {
    const stockAlerts = fuels
      .filter(fuel => {
        const stock = fuel.stock || 0
        const minLevel = fuel.min_stock_level || 0
        return stock <= minLevel
      })
      .map(fuel => ({
        fuel: fuel.name,
        current: parseFloat(fuel.stock) || 0,
        minimum: parseFloat(fuel.min_stock_level) || 0,
      }))
    
    setAlerts(stockAlerts)
  }, [fuels])

  const getStockPercentage = (fuel) => {
    const stock = parseFloat(fuel.stock) || 0
    const minLevel = parseFloat(fuel.min_stock_level) || 0
    if (minLevel === 0) return 100
    const percentage = (stock / minLevel) * 100
    return Math.min(Math.max(percentage, 0), 100)
  }

  const getStockStatus = (fuel) => {
    const  stock = parseFloat(fuel.stock) || 0
    const minLevel = parseFloat(fuel.min_stock_level) || 0
    
    // Se não há nível mínimo definido, considerar como bom
    if (minLevel === 0) return 'good'
    
    // Se o estoque está no mínimo ou acima, está bom
    if (stock >= minLevel) return 'good'
    
    // Se está abaixo do mínimo, verificar o quão crítico está
    const percentage = (stock / minLevel) * 100
    if (percentage <= 50) return 'critical'
    
    // Entre 50% e 100% do mínimo: warning
    return 'warning'
  }

  const handleAddStock = (fuel) => {
    setSelectedFuel(fuel)
    setShowAddStockModal(true)
  }

  const handleAddStockSuccess = () => {
    setShowAddStockModal(false)
    setSelectedFuel(null)
    if (onStockUpdate) {
      onStockUpdate()
    }
  }

  const getTypeAlert = (alert) => {
    const current = parseFloat(alert.current) || 0
    const minimum = parseFloat(alert.minimum) || 0
    if (current < minimum) return 'danger';
    if (current <= minimum * 0.5) return 'warning';
    return 'success';
  }

  const handleAddStockCancel = () => {
    setShowAddStockModal(false)
    setSelectedFuel(null)
  }

  return (
    <div className="stock-dashboard">
      {alerts.length > 0 && (
        <div className="stock-alerts">
          <h3>Alertas de Estoque</h3>
          {alerts.map((alert, index) => (
            <Alert
              key={index}
              type={getTypeAlert(alert)}
              message={`${alert.fuel}: Estoque em ${alert.current} L (mínimo: ${alert.minimum} L)`}
            />
          ))}
        </div>
      )}

      <div className="stock-grid">
        {fuels.map(fuel => {
          const percentage = getStockPercentage(fuel)
          const status = getStockStatus(fuel)
          
          return (
            <div key={fuel.id} className={`stock-card stock-${status}`}>
              <div className="stock-header">
                <h4>{fuel.name}</h4>
                <span className="stock-type">{fuel.type}</span>
              </div>
              <div className="stock-info">
                <div className="stock-quantity">
                  <span className="stock-value">{fuel.stock_quantity || fuel.stock || 0}</span>
                  <span className="stock-unit">L</span>
                </div>
                <div className="stock-minimum">
                  Mínimo: {fuel.min_stock_level || 0} L
                </div>
              </div>
              <div className="stock-bar">
                <div
                  className={`stock-bar-fill stock-bar-${status}`}
                  style={{ width: `${percentage}%` }}
                />
              </div>
              <div className="stock-percentage">
                {percentage.toFixed(1)}% do nível mínimo
              </div>
              <div className="stock-actions" style={{ marginTop: '1rem', paddingTop: '1rem', borderTop: '1px solid #e0e0e0' }}>
                <Button 
                  variant="success" 
                  onClick={() => handleAddStock(fuel)}
                  style={{ width: '100%' }}
                >
                  Adicionar Estoque
                </Button>
              </div>
            </div>
          )
        })}
      </div>

      <Modal
        isOpen={showAddStockModal}
        onClose={handleAddStockCancel}
        title={`Adicionar Estoque - ${selectedFuel?.name || ''}`}
        size="medium"
      >
        {selectedFuel && (
          <AddStockForm
            fuel={selectedFuel}
            onSuccess={handleAddStockSuccess}
            onCancel={handleAddStockCancel}
          />
        )}
      </Modal>
    </div>
  )
}

export default StockDashboard

