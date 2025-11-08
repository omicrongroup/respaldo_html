<?php
class paginado
{
    var $_dali;
	var $_error;
	var $_pagina;
	var $_porPagina = 20;
	var $_query;
	var $_rs;
	var $_total;
	var $_totalPaginas;
	var $_registros;
	var $_siguiente = "Siguiente >";
	var $_anterior = "< Anterior";

	function paginado($dali)
	{
		$this->dali($dali);
	} 
    function dali()
    {
    	switch (func_num_args())
    	{
    		case 1:
    			$this->_dali = func_get_arg(0);
    		break;
    		default:
    			return $this->_dali;
    		break;
    	}
    }
	function error()
	{
		switch (func_num_args())
		{
			case 1:
				$this->_error = func_get_arg(0);
			break;
			default:
				return $this->_error;
			break;
		}
	}
	function pagina()
	{
		switch (func_num_args())
		{
			case 1:
				$this->_pagina = func_get_arg(0);
				$this->_pagina = empty($this->_pagina)?1:$this->_pagina;
			break;
			default:
				return $this->_pagina;
			break;
		}
	} 
	function porPagina()
	{
		switch (func_num_args())
		{
			case 1:
				$this->_porPagina = func_get_arg(0);
			break;
			default:
				return $this->_porPagina;
			break;
		}
	} 
	function total()
	{
		switch (func_num_args())
		{
			case 1:
				$this->_total = func_get_arg(0);
			break;
			default:
				return $this->_total;
			break;
		}
	}
	function totalPaginas()
	{
		switch (func_num_args())
		{
			case 1:
				$this->_totalPaginas = func_get_arg(0);
			break;
			default:
				return $this->_totalPaginas;
			break;
		}
	} 
	function rs()
	{
		switch (func_num_args())
		{
			case 1:
				$this->_rs = func_get_arg(0);
				if(!$this->_rs)
				{
					return false;
				}
				return true;
			break;
			default:
				return $this->_rs;
			break;
		}
	} 
	function registros()
	{
		switch (func_num_args())
		{
			case 1:
				$this->_registros = func_get_arg(0);
			break;
			default:
				return $this->_registros;
			break;
		}
	}
	function desde()
	{
		return (($this->pagina()-1)*$this->porPagina())+1;
	} 
	function hasta()
	{
		return ($this->desde()-1)+$this->registros();
	} 
	function query($query)
	{
		$query_count = preg_replace("select (.*) from", "SELECT COUNT(*) FROM",$query);
		if(!$this->rs( @mysqli_query($query_count, $this->dali()) ))
		{
			$this->error("Ocurrió un error al ejecutar el query <i><b>\"$query_count\"</b></i>. La base dijo : <b>".mysqli_error()."</b>.");
			return false;
		}
		$this->total( mysqli_result($this->rs(), 0) );
		$this->totalPaginas(ceil($this->total() / $this->porPagina()));
		if( $this->pagina() > $this->totalPaginas() )
		{
			$this->error("No exite la p�gina ".$this->pagina()." de resutados. Hay solo un total de ".$this->totalPaginas());
			return false;
		}
		$query .= " LIMIT ".($this->desde()-1).",".$this->porPagina();
		if(!$this->rs( @mysql_query($query, $this->dali()) ))
		{
			$this->error("Ocurrió un error al ejecutar el query \"$query\". La base dijo : ".mysql_error());
			return false;
		}
		$this->registros( mysqli_num_rows( $this->rs() ));
		return true;
	}
	function obtenerArray()
	{
		return mysqli_fetch_array( $this->rs() );
	}
	function siguiente()
	{
		switch (func_num_args())
		{
			case 1:
				$this->_siguiente = func_get_arg(0);
			default:
				if($this->hasta() < $this->total())
				{
					return "<a href=\"?pagina=".($this->pagina()+1).$this->propagar()."\">".$this->_siguiente."</a>";
				}
			break;
		}
	}
	function anterior()
	{
		switch (func_num_args())
		{
			case 1:
				$this->_anterior = func_get_arg(0);
			default:
				if($this->pagina() != 1)
				{
					return "<a href=\"?pagina=".($this->pagina()-1).$this->propagar()."\">".$this->_anterior."</a>";
				}
			break;
		}
	}
	function nroPaginas()
	{
		for($i = 1; $i <= $this->totalPaginas() ; $i++)
		{
			$temp[$i] = "<a href=\"?pagina=$i".$this->propagar()."\">$i</a>";
		}
		$temp[$this->pagina()] = "<b>".$this->pagina()."</b>";
		return implode(" | ", $temp);
	}
	function propagar()
	{
        switch(func_num_args()){
            case 0: 
                foreach($this->_variables as $var)
                    $ret.= "&$var=".$GLOBALS[$var];
                return $ret;
                break;
            default:
                for($i = 0; $i < func_num_args(); $i++)
                {
                    $this->_variables[] = func_get_arg($i);
                }
                break;
        }
	}


}
?>
