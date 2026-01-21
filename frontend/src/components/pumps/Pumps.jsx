import { useEffect, useState } from 'react'
import Layout from '../common/Layout'
import Button from '../common/Button'
import Modal from '../common/Modal'
import Table from '../common/Table'
import Alert from '../common/Alert'
import PumpForm from './PumpForm'
import PumpStatus from './PumpStatus'
import PumpSales from './PumpSales'
import api from '../../services/api'
import { handleApiError } from '../../utils/errorHandler'
import './Pumps.css'

function Pumps() {
  const [pumps, setPumps] = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState(null)
  const [success, setSuccess] = useState(null)
  const [showForm, setShowForm] = useState(false)
  const [showStatus, setShowStatus] = useState(false)
  const [showSales, setShowSales] = useState(false)
  const [selectedPump, setSelectedPump] = useState(null)
  const [editingPump, setEditingPump] = useState(null)

  useEffect(() => {
    loadPumps()
  }, [])

  const loadPumps = async () => {
    try {
      setLoading(true)
      const response = await api.get('/pumps')
      setPumps(response.data.data || [])
      setError(null)
    } catch (err) {
      setError(handleApiError(err))
    } finally {
      setLoading(false)
    }
  }

  const handleCreate = () => {
    setEditingPump(null)
    setShowForm(true)
  }

  const handleEdit = (pump) => {
    setEditingPump(pump)
    setShowForm(true)
  }

  const handleDelete = async (pumpId) => {
    if (!window.confirm('Tem certeza que deseja excluir esta bomba?')) {
      return
    }

    try {
      await api.delete(`/pumps/${pumpId}`)
      setSuccess('Bomba excluída com sucesso!')
      loadPumps()
      setTimeout(() => setSuccess(null), 3000)
    } catch (err) {
      setError(handleApiError(err))
    }
  }

  const handleViewStatus = (pump) => {
    setSelectedPump(pump)
    setShowStatus(true)
  }

  const handleViewSales = (pump) => {
    setSelectedPump(pump)
    setShowSales(true)
  }

  const handleFormClose = () => {
    setShowForm(false)
    setEditingPump(null)
  }

  const handleFormSuccess = () => {
    setShowForm(false)
    setEditingPump(null)
    setSuccess('Bomba salva com sucesso!')
    loadPumps()
    setTimeout(() => setSuccess(null), 3000)
  }

  const columns = [
    { key: 'id', label: 'ID' },
    { key: 'code', label: 'Código' },
    { key: 'fuel.name', label: 'Combustível' },
    {
      key: 'status',
      label: 'Status',
      render: (value) => (
        <span className={`status-badge status-${value}`}>
          {value === 'active' ? 'Ativa' : value === 'maintenance' ? 'Manutenção' : 'Inativa'}
        </span>
      )
    }
  ]

  const actions = (pump) => (
    <>
      <Button variant="success" onClick={() => handleViewSales(pump)}>
        Vendas
      </Button>
      <Button variant="primary" onClick={() => handleEdit(pump)}>
        Editar
      </Button>
      <Button variant="danger" onClick={() => handleDelete(pump.id)}>
        Excluir
      </Button>
    </>
  )

  return (
    <Layout>
      <div className="pumps-page">
        <div className="page-header">
          <h1>Bombas</h1>
          <Button onClick={handleCreate}>Nova Bomba</Button>
        </div>

        {error && <Alert type="danger" message={error} onClose={() => setError(null)} />}
        {success && <Alert type="success" message={success} onClose={() => setSuccess(null)} />}

        {loading ? (
          <div className="loading">Carregando...</div>
        ) : (
          <Table
            columns={columns}
            data={pumps}
            actions={actions}
            emptyMessage="Nenhuma bomba encontrada"
          />
        )}

        <Modal
          isOpen={showForm}
          onClose={handleFormClose}
          title={editingPump ? 'Editar Bomba' : 'Nova Bomba'}
          size="medium"
        >
          <PumpForm
            pump={editingPump}
            onSuccess={handleFormSuccess}
            onCancel={handleFormClose}
          />
        </Modal>

        <Modal
          isOpen={showStatus}
          onClose={() => setShowStatus(false)}
          title="Status da Bomba"
          size="medium"
        >
          {selectedPump && <PumpStatus pump={selectedPump} />}
        </Modal>

        <Modal
          isOpen={showSales}
          onClose={() => setShowSales(false)}
          title="Vendas por Bomba"
          size="large"
        >
          {selectedPump && <PumpSales pump={selectedPump} />}
        </Modal>
      </div>
    </Layout>
  )
}

export default Pumps
