import { useState, useEffect } from 'react'
import Button from '../common/Button'
import api from '../../services/api'
import { formatCurrency, formatDateTime } from '../../utils/validation'
import './SaleReceipt.css'

function SaleReceipt({ sale }) {
  const [saleData, setSaleData] = useState(sale)
  const [loading, setLoading] = useState(false)

  useEffect(() => {
    if (sale.id && !saleData.details) {
      loadSaleDetails()
    }
  }, [sale.id])

  const loadSaleDetails = async () => {
    try {
      setLoading(true)
      const response = await api.get(`/sales/${sale.id}`)
      setSaleData(response.data.data)
    } catch (error) {
      console.error('Erro ao carregar detalhes da venda:', error)
    } finally {
      setLoading(false)
    }
  }

  const handlePrint = () => {
    window.print()
  }

  if (loading) {
    return <div>Carregando...</div>
  }

  return (
    <div className="sale-receipt">
      <div className="receipt-header">
        <h2>Los Hermanos</h2>
        <p>Posto de Combustíveis</p>
      </div>

      <div className="receipt-info">
        <div className="receipt-item">
          <label>Número da Venda:</label>
          <span>#{saleData.id}</span>
        </div>
        <div className="receipt-item">
          <label>Data/Hora:</label>
          <span>{formatDateTime(saleData.created_at)}</span>
        </div>
        {saleData.pump.code && (
          <div className="receipt-item">
            <label>Bomba:</label>
            <span>#{saleData.pump.code}</span>
          </div>
        )}
        {saleData.fuel.name && (
          <div className="receipt-item">
            <label>Combustível:</label>
            <span>{saleData.fuel.name}</span>
          </div>
        )}
      </div>

      <div className="receipt-details">
        <div className="receipt-row">
          <span>Quantidade:</span>
          <span>{saleData.quantity_liters} L</span>
        </div>
        <div className="receipt-row">
          <span>Preço Unitário:</span>
          <span>{formatCurrency(saleData.fuel.price || 0)}</span>
        </div>
        <div className="receipt-row receipt-total">
          <span>Total:</span>
          <span>{formatCurrency(saleData.total_amount || 0)}</span>
        </div>
      </div>

      {saleData.payment_method && (
        <div className="receipt-payment">
          <label>Forma de Pagamento:</label>
          <span>{saleData.payment_method === 'cash' ? 'Dinheiro' : 
                 saleData.payment_method === 'credit_card' ? 'Cartão de Crédito' :
                 saleData.payment_method === 'debit_card' ? 'Cartão de Débito' :
                 saleData.payment_method === 'pix' ? 'PIX' :
                 saleData.payment_method === 'credit' ? 'Crédito' : saleData.payment_method}</span>
        </div>
      )}

      {saleData.client_name && (
        <div className="receipt-client">
          <label>Cliente:</label>
          <span>{saleData.customer.name}</span>
        </div>
      )}

      <div className="receipt-footer">
        <p>Obrigado pela preferência!</p>
      </div>

      <div className="receipt-actions">
        <Button variant="primary" onClick={handlePrint}>
          Imprimir
        </Button>
      </div>
    </div>
  )
}

export default SaleReceipt

