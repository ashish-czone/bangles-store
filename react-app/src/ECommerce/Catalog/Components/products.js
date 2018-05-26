import React, { Component } from 'react';
import { Container, Content, Text, Card, Header, Body, Button, Title, CardItem } from 'native-base';
import { addProduct, listProducts, fetchProducts } from '../Actions/index.js';
import {bindActionCreators} from 'redux';
import {connect} from 'react-redux';

class Products extends Component{

    componentDidMount(){
        this.props.fetchProducts();
    }

    render(){
        return(
            <Container>
                <Header>
                    <Body>
                    <Title>Products</Title>
                    </Body>
                </Header>
                <Content padder>
                    {this.props.products.map((product, index) => {
                        return <Card>
                            <CardItem key={index}>
                                <Text>
                                    {product.title}
                                </Text>
                            </CardItem>
                        </Card>

                    })}


                </Content>
            </Container>
        );
    }
}

function mapStateToProps(state){
    return{
        products : state.products
    };
}

function matchDispatchToProps(dispatch){
    return bindActionCreators({addProduct: addProduct, fetchProducts: fetchProducts, listProducts:listProducts}, dispatch)
}

export default connect(mapStateToProps, matchDispatchToProps)(Products);
