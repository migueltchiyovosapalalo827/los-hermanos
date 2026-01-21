import { useEffect, useState } from 'react'
import Layout from '../common/Layout'
import Button from '../common/Button'
import Modal from '../common/Modal'
import Table from '../common/Table'
import Alert from '../common/Alert'
import ClientForm from './ClientForm'
import ClientHistory from './ClientHistory'
import ClientCredit from './ClientCredit'
import api from '../../services/api'
import { handleApiError } from '../../utils/errorHandler'
import { formatCurrency, formatCPF, formatCNPJ } from '../../utils/validation'
import './Clients.css'

function Clients() {
  const [clients, setClients] = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState(null)
  const [success, setSuccess] = useState(null)
  const [showForm, setShowForm] = useState(false)
  const [showHistory, setShowHistory] = useState(false)
  const [showCredit, setShowCredit] = useState(false)
  const [selectedClient, setSelectedClient] = useState(null)
  const [editingClient, setEditingClient] = useState(null)

  useEffect(() => {
    loadClients()
  }, [])

  const loadClients = async () => {
    try {
      setLoading(true)
      const response = await api.get('/customers')
      setClients(response.data.data || [])
      setError(null)
    } catch (err) {
      setError(handleApiError(err))
    } finally {
      setLoading(false)
    }
  }

  const handleCreate = () => {
    setEditingClient(null)
    setShowForm(true)
  }

  const handleEdit = (client) => {
    setEditingClient(client)
    setShowForm(true)
  }

  const handleDelete = async (clientId) => {
    if (!window.confirm('Tem certeza que deseja excluir este cliente?')) {
      return
    }

    try {
      await api.delete(`/customers/${clientId}`)
      setSuccess('Cliente excluído com sucesso!')
      loadClients()
      setTimeout(() => setSuccess(null), 3000)
    } catch (err) {
      setError(handleApiError(err))
    }
  }

  const handleViewHistory = (client) => {
    setSelectedClient(client)
    setShowHistory(true)
  }

  const handleManageCredit = (client) => {
    setSelectedClient(client)
    setShowCredit(true)
  }

  const handleFormClose = () => {
    setShowForm(false)
    setEditingClient(null)
  }

  const handleFormSuccess = () => {
    setShowForm(false)
    setEditingClient(null)
    setSuccess('Cliente salvo com sucesso!')
    loadClients()
    setTimeout(() => setSuccess(null), 3000)
  }

  const columns = [
    { key: 'id', label: 'ID' },
    { key: 'name', label: 'Nome' },
    {
      key: 'document',
      label: 'NIF',
      render: (value, row) => {
        if (row.document_type === 'cpf') {
          return formatCPF(value)
        }
        return formatCNPJ(value)
      }
    },

    { key: 'phone', label: 'Telefone' },
    {
      key: 'credit_limit',
      label: 'Limite de Crédito',
      render: (value) => formatCurrency(value || 0)
    }
  ]

  const actions = (client) => (
    <>
      <Button variant="outline" onClick={() => handleViewHistory(client)}>
        Histórico
      </Button>
      <Button variant="warning" onClick={() => handleManageCredit(client)}>
        Crédito
      </Button>
      <Button variant="primary" onClick={() => handleEdit(client)}>
        Editar
      </Button>
      <Button variant="danger" onClick={() => handleDelete(client.id)}>
        Excluir
      </Button>
    </>
  )

  return (
    <Layout>
      <div className="clients-page">
        <div className="page-header">
          <h1>Clientes</h1>
          <Button onClick={handleCreate}>Novo Cliente</Button>
        </div>

        {error && <Alert type="danger" message={error} onClose={() => setError(null)} />}
        {success && <Alert type="success" message={success} onClose={() => setSuccess(null)} />}

        {loading ? (
          <div className="loading">Carregando...</div>
        ) : (
          <Table
            columns={columns}
            data={clients}
            actions={actions}
            emptyMessage="Nenhum cliente encontrado"
          />
        )}

        <Modal
          isOpen={showForm}
          onClose={handleFormClose}
          title={editingClient ? 'Editar Cliente' : 'Novo Cliente'}
          size="medium"
        >
          <ClientForm
            client={editingClient}
            onSuccess={handleFormSuccess}
            onCancel={handleFormClose}
          />
        </Modal>

        <Modal
          isOpen={showHistory}
          onClose={() => setShowHistory(false)}
          title="Histórico do Cliente"
          size="large"
        >
          {selectedClient && <ClientHistory client={selectedClient} />}
        </Modal>

        <Modal
          isOpen={showCredit}
          onClose={() => setShowCredit(false)}
          title="Gestão de Crédito"
          size="medium"
        >
          {selectedClient && <ClientCredit client={selectedClient} onUpdate={loadClients} />}
        </Modal>
      </div>
    </Layout>
  )
}

export default Clients

