import React, {Component} from 'react'
import Spinner from '../../Core/Spinner'
import FlashMessage from '../../Core/FlashMessage'
import Cart from './Cart'


export default class AddToCart extends Component{

    constructor(props){
        super(props);
        this.state = {
            loading: false
        };

    }

    handleClick(){
        this.setState({loading: true});
        let url = this.props.url;
        axios.post(url)
            .then( (response) => {
                FlashMessage.showSuccess('Product added to cart');
                Cart.refresh(response.data);
                this.setState({loading: false})
            })
            .catch( (error) => {
                this.setState({loading: false});
            });
    }

    render(){

        return <a className="btn btn-success" onClick={this.handleClick.bind(this)}>
            <span>Add To Cart</span>{this.props.loading && <Spinner/>}
        </a>
    }
}
