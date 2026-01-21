import { useState, useEffect } from 'react'
import api from '../../services/api'
import { formatDateTime } from '../../utils/validation'
import './PumpStatus.css'

function PumpStatus({ pump }) {
  const [status, setStatus] = useState(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    loadStatus()
  }, [pump.id])

  const loadStatus = async () => {
    try {
      setLoading(true)
      const response = await api.get(`/pumps/${pump.id}/status`)
      setStatus(response.data.data)
    } catch (error) {
      console.error('Erro ao carregar status:', error)
    } finally {
      setLoading(false)
    }
  }

  if (loading) {
    return <div>Carregando...</div>
  }

  const statusLabels = {
    active: 'Ativa',
    maintenance: 'Em Manutenção',
    inactive: 'Inativa'
  }

  return (
    <div className="pump-status">
      <div className="status-info">
        <div className="status-item">
          <label>Bomba:</label>
          <span>#{pump.number}</span>
        </div>
        <div className="status-item">
          <label>Status:</label>
          <span className={`status-badge status-${pump.status}`}>
            {statusLabels[pump.status] || pump.status}
          </span>
        </div>
        {status?.last_maintenance && (
          <div className="status-item">
            <label>Última Manutenção:</label>
            <span>{formatDateTime(status.last_maintenance)}</span>
          </div>
        )}
        {status?.next_maintenance && (
          <div className="status-item">
            <label>Próxima Manutenção:</label>
            <span>{formatDateTime(status.next_maintenance)}</span>
          </div>
        )}
      </div>
    </div>
  )
}

export default PumpStatus

